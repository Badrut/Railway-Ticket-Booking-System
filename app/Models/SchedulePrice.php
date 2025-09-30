<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchedulePrice extends Model
{
    protected $fillable = [
        'train_schedule_id',
        'carriage_id',
        'price',
    ];

    public function trainSchedule()
    {
        return $this->belongsTo(TrainSchedule::class);
    }

    public function carriage()
    {
        return $this->belongsTo(Carriage::class);
    }
}
