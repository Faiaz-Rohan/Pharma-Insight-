<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRepresentative extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function territory()
    {
        return $this->belongsTo(Territory::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

}
