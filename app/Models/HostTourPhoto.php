<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostTourPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['host_tour_id','photo_path','is_main'];

    public function tour() {
        return $this->belongsTo(HostTour::class, 'host_tour_id');
    }
}
