<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostHotel extends Model
{
    protected $table = 'host_hotels';

    protected $fillable = [
        'host_id',
        'name',
        'property_type_id',
        'star_rating',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'checkin_from',
        'checkin_until',
        'checkout_from',
        'checkout_until',
        'children_allowed',
        'pets_allowed',
        'status',
        'invoice_name_type',
        'is_active',
        'description',
    ];


    public function host()
    {
        return $this->belongsTo(Host::class);
    }

    public function rooms()
{
    return $this->hasMany(HotelRoom::class, 'hotel_id');
}

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function photos()
    {
        return $this->hasMany(HostHotelPhoto::class, 'hotel_id');
    }

    public function amenities()
    {
        return $this->belongsToMany(
            HotelAmenity::class,
            'host_hotel_amenities',
            'hotel_id',
            'amenity_id'
        );
    }

    public function languages()
    {
        return $this->belongsToMany(
            Language::class,
            'host_hotel_languages',
            'hotel_id',
            'language_id'
        );
    }
}
