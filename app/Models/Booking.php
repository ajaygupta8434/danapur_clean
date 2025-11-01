<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
     protected $fillable = [
        'service_id',
        'name',
        'email',
        'phone',
        'address',
        'date',
        'status',
    ];

 // Relation with Service
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id'); // 'service_id' column name
    }

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
