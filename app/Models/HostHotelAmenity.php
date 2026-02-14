<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostHotelAmenity extends Model
{
    protected $table = 'host_hotel_amenities';

    public $timestamps = false;

    protected $fillable = [
        'hotel_id',
        'amenity_id',
    ];
}
