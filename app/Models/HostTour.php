<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostTour extends Model
{
    use HasFactory;

    protected $fillable = [
        'host_id',
        'name',
        'tour_type_id',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'rating',
        'description',
        'age_limit',
        'price_adult',
        'price_child',
        'free_cancellation',
        'taxes_included',
        'status',
        'is_active'
    ];

    public function host()
    {
        return $this->belongsTo(Host::class);
    }

    public function type()
    {
        return $this->belongsTo(TourType::class, 'tour_type_id');
    }


    public function photos()
    {
        return $this->hasMany(HostTourPhoto::class);
    }

    public function highlights()
    {
        return $this->hasMany(HostTourHighlight::class);
    }

    public function slots()
    {
        return $this->hasMany(HostTourSlot::class);
    }


    public function languages()
    {
        return $this->belongsToMany(Language::class, 'host_tour_languages');
    }
}
