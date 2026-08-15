<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'customer_name',
        'customer_type_id',
        'phone_number',
        'email',
        'city',
        'address',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
public function sales()
{
    return $this->hasMany(Sale::class);
}
    public function customerType()
    {
        return $this->belongsTo(
            CustomerType::class,
            'customer_type_id',
            'customer_type_id'
        );
    }
}