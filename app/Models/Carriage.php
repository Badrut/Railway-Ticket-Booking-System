<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carriage extends Model
{
    protected $fillable = ['train_id', 'type', 'seat_count', 'carriage_number'];

    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    public function tickets()
    {
        return $this->hasMany(TrainTicket::class);
    }

    
}
