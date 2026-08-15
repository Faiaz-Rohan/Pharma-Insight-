<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'customer_id',
        'medical_representative_id',
        'territory_id',
        'sale_date',
        'subtotal',
        'discount',
        'grand_total',
        'paid_amount',
        'payment_status',
        'payment_method',
        'due_date',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    /**
     * Due amount is calculated instead of stored.
     */
    public function getDueAmountAttribute(): float
    {
        return max(
            0,
            round(
                (float) $this->grand_total
                - (float) $this->paid_amount,
                2
            )
        );
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function territory()
    {
        return $this->belongsTo(Territory::class);
    }

    public function medicalRepresentative()
    {
        return $this->belongsTo(
            MedicalRepresentative::class
        );
    }
}