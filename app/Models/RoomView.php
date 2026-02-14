<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomView extends Model
{
    use HasFactory;

    protected $table = 'room_views';

    protected $fillable = [
        'name',
                'status',

    ];
}
