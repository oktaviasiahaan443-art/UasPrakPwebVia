<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        Lapangan::create([
            'nama_lapangan' => 'Lapangan A',
            'harga_per_jam' => 100000,
            'foto_lapangan' => null,
        ]);

        Lapangan::create([
            'nama_lapangan' => 'Lapangan B',
            'harga_per_jam' => 120000,
            'foto_lapangan' => null,
        ]);

        Lapangan::create([
            'nama_lapangan' => 'Lapangan C',
            'harga_per_jam' => 150000,
            'foto_lapangan' => null,
        ]);

        $this->command->info('✅ 3 Lapangan berhasil dibuat!');
    }
}