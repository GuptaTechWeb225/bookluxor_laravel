<?php

namespace App\Services;

use App\Models\HostHotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class HostHotelService
{
    public function create(array $data, int $hostId): HostHotel
    {
        return DB::transaction(function () use ($data, $hostId) {

            $hotel = HostHotel::create([
                'host_id' => $hostId,
                'name' => $data['name'],
                'property_type_id' => $data['property_type'],
                'star_rating' => $data['rating'] ?? 0,

                'address' => $data['address'],
                'city' => $data['city'],
                'country' => $data['country'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],

                'checkin_from' => $data['checkin_from'],
                'checkin_until' => $data['checkin_until'],
                'checkout_from' => $data['checkout_from'],
                'checkout_until' => $data['checkout_until'],

                'children_allowed' => $data['children'],
                'pets_allowed' => $data['pets'],

                'status' => 'pending',
            ]);

            if (!empty($data['amenities'])) {
                $hotel->amenities()->sync($data['amenities']);
            }

            if (!empty($data['languages'])) {
                $hotel->languages()->sync($data['languages']);
            }

            return $hotel;
        });
    }


    public function update(HostHotel $hotel, array $data)
    {
        $hotel->update([
            'name' => $data['name'],
            'property_type_id' => $data['property_type'],
            'star_rating' => $data['rating'],
            'address' => $data['address'],
            'city' => $data['city'],
            'country' => $data['country'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'checkin_from' => $data['checkin_from'] ?? null,
            'checkin_until' => $data['checkin_until'] ?? null,
            'checkout_from' => $data['checkout_from'] ?? null,
            'checkout_until' => $data['checkout_until'] ?? null,
            'children_allowed' => $data['children'] ?? 'yes',
            'pets_allowed' => $data['pets'] ?? 'no',
            'description' => $data['description'] ?? null,
        ]);

        $hotel->amenities()->sync($data['amenities'] ?? []);

        $hotel->languages()->sync($data['languages'] ?? []);

        if (!empty($data['removed_photo_ids'])) {
            $photoIds = explode(',', $data['removed_photo_ids']);
            $hotel->photos()->whereIn('id', $photoIds)->delete();
        }

        if (!empty($data['photos'])) {

            $order = $hotel->photos()->max('sort_order') ?? 0;

            foreach ($data['photos'] as $file) {

                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // ✅ store in storage/app/public/hotel/photos
                Storage::disk('public')->putFileAs(
                    'hotel/photos',
                    $file,
                    $filename
                );

                // ✅ store ONLY filename in DB
                $hotel->photos()->create([
                    'path'       => $filename,
                    'sort_order' => ++$order,
                ]);
            }
        }



        return $hotel;
    }
}
