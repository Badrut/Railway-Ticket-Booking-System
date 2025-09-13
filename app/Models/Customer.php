<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'nik', 'user_id'];

    public function tickets()
    {
        return $this->hasMany(TrainTicket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
