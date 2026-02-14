<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelRoom extends Model
{
    protected $fillable = [
        'hotel_id',
        'room_name',
        'room_type_id',
        'total_rooms',
        'max_guests',
        'room_size',
        'room_size_unit',
        'smoking_allowed',
        'base_price',
        'currency',
        'is_nonrefund',
        'is_weekly',
        'discounts',
        'cancelWindow',
        'cancelCharge',
        'nonRefundDiscount',
        'nonRefundPrice',
        'weeklyDiscount'
    ];


    protected $casts = [
        'discounts' => 'array',
        'is_nonrefund' => 'boolean',
        'is_weekly' => 'boolean',
        'nonRefundDiscount' => 'float',
        'nonRefundPrice' => 'float',
        'weeklyDiscount' => 'float',
    ];

    public function hotel()
    {
        return $this->belongsTo(HostHotel::class);
    }

    // App\Models\HotelRoom.php

public function roomType()
{
    return $this->belongsTo(RoomDetail::class, 'room_type_id');
}


public function beds()
{
    return $this->belongsToMany(
        RoomBed::class,
        'hotel_room_beds',
        'hotel_room_id', // FK for HotelRoom
        'bed_type_id'    // FK for RoomBed (THIS MUST MATCH DB)
    )
    ->withPivot('quantity')
    ->withTimestamps();
}


    public function bathroomItems()
    {
        return $this->belongsToMany(BathroomItem::class, 'hotel_room_bathroom_items')
            ->withTimestamps();
    }

    public function generalAmenities()
    {
        return $this->belongsToMany(GeneralAmenity::class, 'hotel_room_general_amenities')
            ->withTimestamps();
    }

    public function foodDrinks()
    {
        return $this->belongsToMany(FoodDrink::class, 'hotel_room_food_drinks')
            ->withTimestamps();
    }

    public function views()
    {
        return $this->belongsToMany(RoomView::class, 'hotel_room_views')
            ->withTimestamps();
    }
}
