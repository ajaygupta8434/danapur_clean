<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcription extends Model
{
    use HasFactory;
     protected $fillable = [
        'plan_id',
        'name',
        'phone',
        'address',
        'requirement'
    ];

    // Optional: Relationship with Plan
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
