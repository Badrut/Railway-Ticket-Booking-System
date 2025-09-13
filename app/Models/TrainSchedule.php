<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainSchedule extends Model
{
    protected $fillable = [
        'train_id',
        'departure_date',
        'departure_time',
        'arrival_time',
        'origin',
        'destination',
        'price'
    ];

    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
