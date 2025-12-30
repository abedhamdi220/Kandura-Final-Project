<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'customer_id',
        'invoice_number',
        'total_amount',
        'status',
        'issued_at',
        'due_date'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'due_date' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Generate a unique invoice number safely.
     * Uses pessimistic locking to prevent race conditions.
     */
    public static function generateInvoiceNumber()
    {
        // استخدام معاملة قاعدة بيانات منفصلة لضمان التسلسل
        // أو الاعتماد على أن الاستدعاء يحدث داخل Transaction موجودة بالفعل (وهو الحال في OrderService)
        
        // lockForUpdate: يمنع أي عملية قراءة أخرى لهذا الصف حتى تنتهي المعاملة الحالية
        $lastInvoice = self::lockForUpdate()->latest('id')->first();
        
        $nextId = $lastInvoice ? $lastInvoice->id + 1 : 1;
        
        return 'INV-' . date('Y') . '-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['q'] ?? null, function ($q, $search) {
            $q->where(function ($subQ) use ($search) {
                $subQ->where('invoice_number', 'like', "%{$search}%")
                     ->orWhereHas('customer', function ($c) use ($search) {
                         $c->where('phone', 'like', "%{$search}%")
                           ->orWhereHas('profile', fn($p) => $p->where('name', 'like', "%{$search}%"));
                     });
            });
        });

        $query->when($filters['status'] ?? null, function ($q, $status) {
            $q->where('status', $status);
        });

        if (!empty($filters['date_from'])) {
            $query->whereDate('issued_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('issued_at', '<=', $filters['date_to']);
        }

        return $query;
    }
}