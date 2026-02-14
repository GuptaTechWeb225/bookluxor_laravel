<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostTourSlot extends Model
{
    use HasFactory;

    protected $fillable = ['host_tour_id', 'slot'];

    public function tour()
    {
        return $this->belongsTo(HostTour::class, 'host_tour_id');
    }
}
