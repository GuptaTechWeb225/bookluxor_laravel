<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomDetail extends Model
{
    use HasFactory;

    protected $table = 'room_details';

    protected $fillable = [
        'room_type',
        'description',
        'max_guests',
        'price',
        'status',

    ];
}
