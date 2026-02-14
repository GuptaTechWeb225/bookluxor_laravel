<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralAmenity extends Model
{
    use HasFactory;

    protected $table = 'general_amenities';

    protected $fillable = [
        'name',
        'status',

    ];
}
