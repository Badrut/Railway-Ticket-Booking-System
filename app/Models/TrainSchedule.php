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
    ];

    public function train()
    {
        return $this->belongsTo(Train::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function schedulePrices()
    {
        return $this->hasMany(SchedulePrice::class, 'train_schedule_id');
    }

    public function carriages()
    {
        return $this->belongsToMany(Carriage::class, 'schedule_prices')
            ->withPivot('price');
    }
}
