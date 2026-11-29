<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerTenantOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_manage_products_and_categories_only_for_their_tenant(): void
    {
        [$owner, $tenant] = $this->ownerWithTenant('Kantin Utama');
        $this->assertSame('owner', $owner->role);
        $this->assertSame('active', $owner->status);
        $this->assertTrue($owner->ownedTenant()->exists());
        [$otherOwner, $otherTenant] = $this->ownerWithTenant('Kantin Lain');
        $category = Category::create(['tenant_id' => $tenant->id, 'name' => 'Makanan']);
        $otherCategory = Category::create(['tenant_id' => $otherTenant->id, 'name' => 'Minuman']);

        $this->actingAs($owner)->post(route('owner.products.store'), [
            'name' => 'Nasi Ayam', 'price' => 15000, 'stock' => 8,
            'category_id' => $category->id, 'is_active' => 1,
        ])->assertRedirect();

        $product = Product::where('tenant_id', $tenant->id)->firstOrFail();
        $this->assertSame($category->id, $product->category_id);

        $this->actingAs($owner)->put(route('owner.products.update', $product), [
            'name' => 'Nasi Ayam Spesial', 'price' => 17000, 'stock' => 6,
            'category_id' => $category->id, 'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Nasi Ayam Spesial', 'stock' => 6]);

        $this->actingAs($owner)->put(route('owner.categories.update', $category), [
            'name' => 'Menu Utama', 'description' => 'Menu utama tenant',
        ])->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Menu Utama']);

        $this->actingAs($owner)->post(route('owner.products.store'), [
            'name' => 'Produk Silang', 'price' => 5000, 'stock' => 2,
            'category_id' => $otherCategory->id, 'is_active' => 1,
        ])->assertSessionHasErrors('category_id');

        $this->actingAs($otherOwner)->put(route('owner.products.update', $product), [
            'name' => 'Ubah Tenant Lain', 'price' => 1, 'stock' => 1,
            'category_id' => null, 'is_active' => 1,
        ])->assertNotFound();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'tenant_id' => $tenant->id, 'name' => 'Nasi Ayam Spesial']);
        $this->assertDatabaseMissing('products', ['name' => 'Produk Silang']);

        $this->actingAs($owner)->delete(route('owner.categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'category_id' => null]);
        $this->actingAs($owner)->delete(route('owner.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_owner_can_update_only_their_tenant_settings(): void
    {
        [$owner, $tenant] = $this->ownerWithTenant('Kantin Awal');
        [$otherOwner, $otherTenant] = $this->ownerWithTenant('Kantin Sebelah');

        $this->actingAs($owner)->put(route('owner.tenant.update'), [
            'name' => 'Kantin Baru', 'description' => 'Menu rumahan', 'contact_phone' => '08123456789',
            'opening_time' => '07:00', 'closing_time' => '14:00', 'is_open' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('tenants', ['id' => $tenant->id, 'name' => 'Kantin Baru', 'is_open' => 1]);
        $this->actingAs($otherOwner)->get(route('owner.dashboard'))->assertOk()->assertSee('Kantin Sebelah');
        $this->assertDatabaseHas('tenants', ['id' => $otherTenant->id, 'name' => 'Kantin Sebelah']);
    }

    public function test_checkout_persists_authoritative_order_items_and_stock_and_owner_sees_only_their_orders(): void
    {
        [$owner, $tenant] = $this->ownerWithTenant('Kantin Satu');
        [, $otherTenant] = $this->ownerWithTenant('Kantin Dua');
        $product = Product::create([
            'tenant_id' => $tenant->id, 'name' => 'Roti', 'price' => 4000,
            'stock' => 5, 'is_active' => true,
        ]);
        $otherProduct = Product::create([
            'tenant_id' => $otherTenant->id, 'name' => 'Teh', 'price' => 3000,
            'stock' => 5, 'is_active' => true,
        ]);

        $response = $this->postJson('/pelanggan/pesanan', [
            'tenant_id' => $tenant->id,
            'customer_name' => 'Siswa Contoh',
            'class_name' => 'XI RPL 1',
            'order_source' => 'class',
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertCreated()->assertJsonPath('total', 8000);

        $order = Order::with('items')->where('order_number', $response->json('id'))->firstOrFail();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'tenant_id' => $tenant->id, 'customer_name' => 'Siswa Contoh']);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2, 'subtotal' => 8000]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);

        $this->actingAs($owner)->get(route('owner.orders.show', $order))->assertOk()->assertSee('Siswa Contoh')->assertSee('Roti');
        $this->actingAs($owner)->get(route('owner.orders.show', Order::create([
            'tenant_id' => $otherTenant->id, 'customer_name' => 'Siswa Lain', 'order_number' => 'OTHER-ORDER',
            'order_source' => 'direct', 'status' => 'pending', 'total' => 3000,
        ])))->assertNotFound();
    }

    public function test_cashier_status_updates_are_saved_and_attributed_to_a_cashier_in_the_same_tenant(): void
    {
        [$owner, $tenant] = $this->ownerWithTenant('Kantin');
        $cashier = $this->createUser('cashier', $tenant->id);
        $order = Order::create([
            'tenant_id' => $tenant->id, 'customer_name' => 'Siswa', 'order_number' => 'JY-TEST-1',
            'order_source' => 'direct', 'status' => 'pending', 'total' => 9000,
        ]);

        $this->actingAs($cashier)->patchJson(route('kasir.orders.status', ['tenantId' => $tenant->id, 'order' => $order->id]), [
            'status' => 'Pesanan Selesai',
        ])->assertOk()->assertJsonPath('status', 'Pesanan Selesai');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id, 'status' => 'completed', 'cashier_id' => $cashier->id,
        ]);

        $this->actingAs($owner)->get(route('owner.cashiers'))->assertOk()->assertSee($cashier->name);
        $this->actingAs($owner)->get(route('owner.transactions'))->assertOk()->assertSee($order->order_number);
        $this->actingAs($owner)->get(route('owner.reports'))->assertOk()->assertSee('Pendapatan Bulan ini');

        [, $otherTenant] = $this->ownerWithTenant('Kantin Lain');
        $otherCashier = $this->createUser('cashier', $otherTenant->id);
        $this->actingAs($otherCashier)->get(route('kasir.orders', ['tenantId' => $tenant->id]))->assertNotFound();
    }

    private function ownerWithTenant(string $name): array
    {
        $owner = $this->createUser('owner');
        $tenant = Tenant::create(['name' => $name, 'owner_id' => $owner->id]);

        return [$owner, $tenant];
    }

    private function createUser(string $role, ?int $tenantId = null): User
    {
        $sequence = User::count() + 1;
        return User::create([
            'name' => ucfirst($role).' Test '.$sequence,
            'email' => $role.$sequence.'@example.test',
            'password' => Hash::make('correct-horse-battery-staple'),
            'role' => $role,
            'status' => 'active',
            'tenant_id' => $tenantId,
        ]);
    }
}
