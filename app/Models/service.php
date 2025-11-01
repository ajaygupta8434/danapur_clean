<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Rating;
class service extends Model
{
    use HasFactory;
    protected $fillable = [
        'admin_id',
        'title',
        'price',
        'description',
        'image',
        'hero_banner',
        'point1',
        'point2',
        'point3',
        'point4',
    ];

     // Service.php (Model)
public function ratings()
{
    return $this->hasMany(Rating::class);
}


}
