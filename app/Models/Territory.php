<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Territory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function medicalRepresentatives()
    {
        return $this->hasMany(MedicalRepresentative::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
