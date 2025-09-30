<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainTicket extends Model
{
    protected $fillable = ['order_id', 'customer_id', 'carriage_id', 'code_order', 'status', 'seat_number'];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function carriage()
    {
        return $this->belongsTo(Carriage::class);
    }
}
