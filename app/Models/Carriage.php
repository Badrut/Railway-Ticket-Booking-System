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

    public function schedules()
    {
        return $this->belongsToMany(TrainSchedule::class, 'schedule_prices')
            ->withPivot('price');
    }

    public function schedulePrices()
    {
        return $this->hasMany(SchedulePrice::class, 'carriage_id');
    }
}
