<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'nama_client',
    'no_hp',
    'jenis_makeup',
    'tanggal_booking',
    'jam',
    'lokasi',
    'harga',
    'status',
    'catatan'
];
}
