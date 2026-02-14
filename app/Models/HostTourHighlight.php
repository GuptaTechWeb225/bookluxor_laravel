<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostTourHighlight extends Model
{
    use HasFactory;

    protected $fillable = ['host_tour_id', 'highlight'];

    public function tour()
    {
        return $this->belongsTo(HostTour::class, 'host_tour_id');
    }
}
