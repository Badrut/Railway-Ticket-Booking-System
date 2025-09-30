<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    protected $fillable = ['name', 'max_carriages'];

    public function schedules()
    {
        return $this->hasMany(TrainSchedule::class);
    }

    public function carriages()
    {
        return $this->hasMany(Carriage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
