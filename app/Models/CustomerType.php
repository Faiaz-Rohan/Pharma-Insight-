<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    use HasFactory;

    protected $table = 'customer_type';

    protected $primaryKey = 'customer_type_id';

    protected $guarded = [];

    public function customers()
    {
        return $this->hasMany(Customer::class, 'customer_type_id', 'customer_type_id');
    }
}