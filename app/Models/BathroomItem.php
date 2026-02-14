<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BathroomItem extends Model
{
    use HasFactory;

    protected $table = 'bathroom_items';

    protected $fillable = [
        'name',
        'status',

    ];
}
