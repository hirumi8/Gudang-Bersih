<?php

namespace Database\Seeders;

use App\Models\AlatKebersihan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatKebersihanSeeder extends Seeder
{
    public function run(): void
    {
        $alat = [
            [
                'nama_alat' => 'Sapu Ijuk',
                'gambar' => 'images/tools/sapu.png',
                'jenis' => 'Sapu',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 1',
            ],
            [
                'nama_alat' => 'Pel',
                'previous_name' => 'Pel Microfiber',
                'gambar' => 'images/tools/pel.png',
                'jenis' => 'Alat Pel',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 1',
            ],
            [
                'nama_alat' => 'Vacuum Cleaner',
                'gambar' => 'images/tools/vacuum.png',
                'jenis' => 'Penyedot Debu',
                'kondisi' => 'Perlu Perbaikan',
                'lokasi_penyimpanan' => 'Ruang Teknisi',
            ],
            [
                'nama_alat' => 'Lap Microfiber',
                'gambar' => 'images/tools/lap.png',
                'jenis' => 'Lap',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Lemari Kebersihan Lantai 2',
            ],
            [
                'nama_alat' => 'Kemoceng',
                'previous_name' => 'Kemoceng Microfiber',
                'gambar' => 'images/tools/kemoceng.png',
                'jenis' => 'Kemoceng',
                'kondisi' => 'Baik',
                'lokasi_penyimpanan' => 'Gudang Lantai 2',
            ],
        ];

        DB::transaction(function () use ($alat): void {
            AlatKebersihan::query()
                ->whereIn('nama_alat', [
                    'Ember Serbaguna 10 Liter',
                    'Sikat Toilet',
                    'Cairan Pembersih Serbaguna',
                ])
                ->delete();

            foreach ($alat as $item) {
                $previousName = $item['previous_name'] ?? $item['nama_alat'];
                unset($item['previous_name']);

                $record = AlatKebersihan::query()
                    ->whereIn('nama_alat', array_unique([$item['nama_alat'], $previousName]))
                    ->first() ?? new AlatKebersihan();

                $record->fill($item)->save();
            }
        });
    }
}
