<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangans';
    
    protected $fillable = [
        'nama_lapangan',
        'harga_per_jam',
        'foto_lapangan',
    ];

    protected $casts = [
        'harga_per_jam' => 'decimal:2',
    ];

    public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}