<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Booking extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'tb_booking';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'lapangan_id',
        'date',
        'start_time',
        'end_time',
        'total_price',
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function lapangan() {
        return $this->belongsTo(Lapangan::class, 'lapangan_id', 'id');
    }

    // Tambahkan relasi pembayaran
    public function pembayaran() {
        return $this->hasOne(Pembayaran::class, 'booking_id', 'id');
    }
}