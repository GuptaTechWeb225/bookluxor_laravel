<?php

namespace App\Services;

use App\Models\HostTour;
use App\Models\HostTourSlot;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class HostTourService
{
    public function createTour(array $data, $host)
    {
        return DB::transaction(function () use ($data, $host) {

            if (!$host->host_pan || !$host->paypal_email || !$host->payment_method) {
                $host->update([
                    'host_pan' => $data['host_pan'] ?? $host->host_pan,
                    'paypal_email' => $data['paypal_email'] ?? $host->paypal_email,
                    'payment_method' => $data['payment_method'] ?? $host->payment_method,
                ]);
            }

            $tour = HostTour::create([
                'host_id' => $host->id,
                'name' => $data['name'],
                'address' => $data['address'],
                'city' => $data['city'],
                'country' => $data['country'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'tour_type_id' => $data['tour_type_id'],
                'rating' => $data['rating'],
                'description' => $data['description'],
                'age_limit' => $data['age_limit'] ?? null,
                'price_adult' => $data['price_adult'],
                'price_child' => $data['price_child'] ?? null,
                'free_cancellation' => $data['free_cancellation'],
                'taxes_included' => $data['taxes_included'],
                'status' => 'pending',
            ]);

            if (!empty($data['slots'])) {
                foreach ($data['slots'] as $slot) {
                    HostTourSlot::create([
                        'host_tour_id' => $tour->id,
                        'slot' => $slot,
                    ]);
                }
            }

            if (!empty($data['highlight_names'])) {
                $tour->highlights()->createMany(
                    array_map(fn($h) => ['name' => $h], $data['highlight_names'])
                );
            }

            if (!empty($data['languages'])) {
                $tour->languages()->sync($data['languages']);
            }


            if (!empty($data['photos']) && is_array($data['photos'])) {

                Log::info('Photos received for upload', ['count' => count($data['photos'])]);

                foreach ($data['photos'] as $index => $file) {

                    if ($file instanceof UploadedFile) {

                        Log::info('Processing uploaded file', [
                            'original_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getMimeType(),
                            'size' => $file->getSize()
                        ]);

                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                        // 👉 storage/app/public/tour/photos
                        $path = Storage::disk('public')->putFileAs(
                            'tour/photos',
                            $file,
                            $filename
                        );

                        Log::info('Photo saved to storage', ['path' => $path]);

                        $tour->photos()->create([
                            'photo_path' => $filename,
                            'is_main'    => $index === 0,
                        ]);

                        Log::info('Photo record created in DB', [
                            'filename' => $filename,
                            'is_main' => $index === 0
                        ]);
                    } else {
                        Log::warning('Skipped file, not an instance of UploadedFile', ['file' => $file]);
                    }
                }
            } else {
                Log::info('No photos to upload or photos is not an array', ['photos' => $data['photos'] ?? null]);
            }
            return $tour;
        });
    }


    public function updateTour(array $data, HostTour $tour)
{
    return DB::transaction(function () use ($data, $tour) {
        $tour->update([
           'name' => $data['name'],
                'address' => $data['address'],
                'city' => $data['city'],
                'country' => $data['country'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'tour_type_id' => $data['tour_type_id'],
                'rating' => $data['rating'],
                'description' => $data['description'],
                'age_limit' => $data['age_limit'] ?? null,
                'price_adult' => $data['price_adult'],
                'price_child' => $data['price_child'] ?? null,
                'free_cancellation' => $data['free_cancellation'],
                'taxes_included' => $data['taxes_included'],
        ]);

        // Slots
        $tour->slots()->delete();
        foreach ($data['slots'] ?? [] as $slot) {
            HostTourSlot::create([
                'host_tour_id' => $tour->id,
                'slot' => $slot,
            ]);
        }

        // Highlights
        $tour->highlights()->delete();
        if (!empty($data['highlight_names'])) {
            $tour->highlights()->createMany(
                array_map(fn($h) => ['name' => $h], $data['highlight_names'])
            );
        }

        // Languages
        $tour->languages()->sync($data['languages'] ?? []);

        // New Photos
        if (!empty($data['photos'])) {
            foreach ($data['photos'] as $file) {
                if ($file instanceof UploadedFile) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('tour/photos', $filename, 'public');

                    $tour->photos()->create([
                        'photo_path' => $filename,
                        'is_main' => $tour->photos->isEmpty(),
                    ]);
                }
            }
        }

        // Delete existing photos if requested
        if (!empty($data['delete_photos'])) {
            $tour->photos()->whereIn('id', $data['delete_photos'])->delete();
        }

        return $tour;
    });
}
}
