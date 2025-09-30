<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['nik', 'name', 'user_id'];

    public function tickets()
    {
        return $this->hasMany(TrainTicket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
