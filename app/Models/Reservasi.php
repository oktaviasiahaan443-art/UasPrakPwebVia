<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lapangan_id',
        'tanggal_reservasi',
        'jam_mulai',
        'durasi',
        'total_bayar',
        'status',
        'bukti_transfer',
    ];

    protected $casts = [
        'total_bayar' => 'decimal:2',
        'tanggal_reservasi' => 'date',
        'jam_mulai' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }
}