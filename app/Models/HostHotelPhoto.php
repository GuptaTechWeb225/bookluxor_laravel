<?php

namespace App\Models;

use App\Traits\StorageTrait;
use Illuminate\Database\Eloquent\Model;

class HostHotelPhoto extends Model
{
    use StorageTrait;

    protected $table = 'host_hotel_photos';

    protected $fillable = ['hotel_id', 'path', 'is_main', 'sort_order'];

    protected $casts = [
        'is_main' => 'boolean',
    ];

    public function hotel()
    {
        return $this->belongsTo(HostHotel::class, 'hotel_id');
    }

    /**
     * Return a single string URL for <img src="">
     */
  public function getFullUrlAttribute(): string
{
    $path = $this->path;

    if (empty($path)) {
        return asset('assets/back-end/img/no-image.png');
    }

    $storageRecord = $this->storage?->where('key', 'path')->first();
    $disk = $storageRecord?->value ?? 'public';

    $link = $this->storageLink('hotel/photos', $path, $disk);

    // 🔥 ARRAY → STRING conversion
    return is_array($link)
        ? ($link['path'] ?? asset('assets/back-end/img/no-image.png'))
        : $link;
}

    protected $appends = ['full_url'];
}