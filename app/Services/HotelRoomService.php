<?php

namespace App\Services;

use App\Models\HotelRoom;
use Illuminate\Support\Facades\DB;

class HotelRoomService
{
    public function store(array $data, int $hotelId): HotelRoom
    {
        return DB::transaction(function () use ($data, $hotelId) {

            $room = HotelRoom::create([
                'hotel_id'          => $hotelId,
                'room_name'         => $data['room_name'],
                'room_type_id'      => $data['room_type_id'],
                'total_rooms'       => $data['total_rooms'],
                'max_guests'        => $data['max_guests'],
                'room_size'         => $data['room_size'],
                'room_size_unit'    => $data['room_size_unit'],
                'smoking_allowed'   => $data['smoking_allowed'],
                'base_price'        => $data['base_price'],
                'currency'          => 'EGP',

                'discounts'         => $data['discounts'] ?? null,
                'cancelWindow'      => $data['cancelWindow'] ?? null,
                'cancelCharge'      => $data['cancelCharge'] ?? null,

                'is_nonrefund'      => $data['is_nonrefund'],
                'nonRefundDiscount' => $data['is_nonrefund'] ? $data['nonRefundDiscount'] : null,
                'nonRefundPrice'    => $data['is_nonrefund'] ? $data['nonRefundPrice'] : null,

                'is_weekly'         => $data['is_weekly'],
                'weeklyDiscount'    => $data['is_weekly'] ? $data['weeklyDiscount'] : null,
            ]);

            if (!empty($data['beds'])) {
                foreach ($data['beds'] as $bedTypeId => $qty) {
                    if ($qty > 0) {
                        $room->beds()->attach($bedTypeId, [
                            'quantity' => $qty
                        ]);
                    }
                }
            }

            if (!empty($data['bathroom_items'])) {
                $room->bathroomItems()->sync($data['bathroom_items']);
            }

            if (!empty($data['general_amenities'])) {
                $room->generalAmenities()->sync($data['general_amenities']);
            }

            if (!empty($data['food_drinks'])) {
                $room->foodDrinks()->sync($data['food_drinks']);
            }

            if (!empty($data['room_views'])) {
                $room->views()->sync($data['room_views']);
            }

            return $room;
        });
    }


    public function update(array $data, HotelRoom $room): HotelRoom
    {
        return DB::transaction(function () use ($data, $room) {

            $room->update([
                'room_name'         => $data['room_name'],
                'room_type_id'      => $data['room_type_id'],
                'total_rooms'       => $data['total_rooms'],
                'max_guests'        => $data['max_guests'],
                'room_size'         => $data['room_size'],
                'room_size_unit'    => $data['room_size_unit'],
                'smoking_allowed'   => $data['smoking_allowed'],
                'base_price'        => $data['base_price'],
                'discounts'         => $data['discounts'] ?? null,
                'cancelWindow'      => $data['cancelWindow'] ?? null,
                'cancelCharge'      => $data['cancelCharge'] ?? null,
                'is_nonrefund'      => $data['is_nonrefund'],
                'nonRefundDiscount' => $data['is_nonrefund'] ? ($data['nonRefundDiscount'] ?? null) : null,
                'nonRefundPrice'    => $data['is_nonrefund'] ? ($data['nonRefundPrice'] ?? null) : null,
                'is_weekly'         => $data['is_weekly'],
                'weeklyDiscount'    => $data['is_weekly'] ? ($data['weeklyDiscount'] ?? null) : null,
            ]);

            // Sync beds
            $room->beds()->detach();
            if (!empty($data['beds'])) {
                foreach ($data['beds'] as $bedTypeId => $qty) {
                    if ($qty > 0) {
                        $room->beds()->attach($bedTypeId, ['quantity' => $qty]);
                    }
                }
            }

            // Sync others
            $room->bathroomItems()->sync($data['bathroom_items'] ?? []);
            $room->generalAmenities()->sync($data['general_amenities'] ?? []);
            $room->foodDrinks()->sync($data['food_drinks'] ?? []);
            $room->views()->sync($data['room_views'] ?? []);

            return $room;
        });
    }
}
