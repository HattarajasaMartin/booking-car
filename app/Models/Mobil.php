<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

    protected $fillable = [
        'nama', 'tipe', 'icon', 'kursi', 'transmisi', 'harga', 'foto', 'kota'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'car_id');
    }
}