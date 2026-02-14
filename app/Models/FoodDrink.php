<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodDrink extends Model
{
    use HasFactory;

    protected $table = 'food_drinks';

    protected $fillable = [
        'name',
        'status',

    ];
}
