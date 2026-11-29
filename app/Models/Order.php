<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['tenant_id', 'student_id', 'customer_name', 'cashier_id', 'order_number', 'order_source', 'class_name', 'note', 'status', 'payment_method', 'total', 'paid_at'];

    protected function casts(): array { return ['total' => 'decimal:2', 'paid_at' => 'datetime']; }
    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function cashier(): BelongsTo { return $this->belongsTo(User::class, 'cashier_id'); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
