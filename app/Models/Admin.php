<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // 👈 important
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Custom table name
    protected $table = 'admins';

    // Mass assignable fields
    protected $fillable = [
        'name', 'email', 'phone', 'role', 'password', 'status'
    ];

    // Hide password in JSON
    protected $hidden = [
        'password',
        'remember_token', // optional but recommended
    ];
}
