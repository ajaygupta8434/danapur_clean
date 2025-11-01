<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'service_id',   // Jo service rating ke liye hai
        'name',         // User ka name
        'rating',       // 1-5 star
        'comment'       // Optional comment
    ];

    // Relationship: Rating belongs to Service
    public function service()
{
    return $this->belongsTo(Service::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}


}


