<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('admin.tenant.index');
    }

    public function data(): JsonResponse
    {
        return response()->json(Tenant::query()->with('owner:id,name,email')->orderBy('id')->get());
    }

    public function owners(): JsonResponse
    {
        $owners = User::query()
            ->where('role', 'owner')
            ->with('ownedTenant:id,owner_id')
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->map(fn (User $owner) => [
                'id' => $owner->id,
                'name' => $owner->name,
                'email' => $owner->email,
                'tenant_id' => $owner->ownedTenant?->id,
            ]);

        return response()->json($owners);
    }

    public function store(Request $request): JsonResponse
    {
        $tenant = Tenant::create($this->validatedData($request));

        return response()->json($tenant->load('owner:id,name,email'), 201);
    }

    public function update(Request $request, Tenant $tenant): JsonResponse
    {
        $tenant->update($this->validatedData($request, $tenant));

        return response()->json($tenant->refresh()->load('owner:id,name,email'));
    }

    public function destroy(Tenant $tenant): JsonResponse
    {
        $tenant->delete();

        return response()->json(['message' => 'Tenant removed.']);
    }

    private function validatedData(Request $request, ?Tenant $tenant = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'owner')),
                Rule::unique('tenants', 'owner_id')->ignore($tenant?->id),
            ],
        ]);
    }
}
