<?php

namespace Database\Seeders;

use App\Models\AlatKebersihan;
use Illuminate\Database\Seeder;

class AdditionalAlatSeeder extends Seeder
{
    public function run(): void
    {
        $alat = [
            [
                'nama_alat' => 'Sapu Lidi',
                'gambar' => 'images/tools/sapu.png',
                'jenis' => 'Sapu',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 1',
            ],
            [
                'nama_alat' => 'Pel Microfiber Cadangan',
                'gambar' => 'images/tools/pel.png',
                'jenis' => 'Alat Pel',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 1',
            ],
            [
                'nama_alat' => 'Lap Kaca Microfiber',
                'gambar' => 'images/tools/lap.png',
                'jenis' => 'Lap',
                'kondisi' => 'Perlu Perbaikan',
                'lokasi_penyimpanan' => 'Lemari Kebersihan Lantai 2',
            ],
            [
                'nama_alat' => 'Kemoceng Gagang Panjang',
                'gambar' => 'images/tools/kemoceng.png',
                'jenis' => 'Kemoceng',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 2',
            ],
        ];

        foreach ($alat as $item) {
            AlatKebersihan::query()->updateOrCreate(
                ['nama_alat' => $item['nama_alat']],
                $item,
            );
        }
    }
}
