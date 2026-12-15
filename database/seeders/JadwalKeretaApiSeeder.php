<?php

namespace Database\Seeders;

use App\Models\JadwalKeretaApi;
use Illuminate\Database\Seeder;

class JadwalKeretaApiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'gambar_kereta' => 'kereta-1.jpg',
                'nama_kereta' => 'Argo Bromo Anggrek',
                'stasiun_asal' => 'Gambir (GMR)',
                'stasiun_tujuan' => 'Surabaya Pasarturi (SBI)',
                'jam_keberangkatan' => '08:20:00',
                'jam_kedatangan' => '19:05:00',
            ],
            [
                'gambar_kereta' => 'kereta-2.jpg',
                'nama_kereta' => 'Taksaka',
                'stasiun_asal' => 'Gambir (GMR)',
                'stasiun_tujuan' => 'Yogyakarta (YK)',
                'jam_keberangkatan' => '09:20:00',
                'jam_kedatangan' => '15:35:00',
            ],
            [
                'gambar_kereta' => 'kereta-3.jpg',
                'nama_kereta' => 'Lodaya',
                'stasiun_asal' => 'Bandung (BD)',
                'stasiun_tujuan' => 'Solo Balapan (SLO)',
                'jam_keberangkatan' => '07:00:00',
                'jam_kedatangan' => '14:40:00',
            ],
            [
                'gambar_kereta' => 'kereta-4.jpg',
                'nama_kereta' => 'Parahyangan',
                'stasiun_asal' => 'Gambir (GMR)',
                'stasiun_tujuan' => 'Bandung (BD)',
                'jam_keberangkatan' => '11:15:00',
                'jam_kedatangan' => '14:05:00',
            ],
        ];

        foreach ($data as $item) {
            JadwalKeretaApi::create($item);
        }
    }
}