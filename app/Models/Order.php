<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['train_schedule_id', 'user_id', 'order_date', 'quantity', 'total_price', 'status'];

    public function trainSchedule()
    {
        return $this->belongsTo(TrainSchedule::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(TrainTicket::class);
    }
}
