<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AlatKebersihan extends Model
{
    protected $table = 'alat_kebersihan';

    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'nama_alat',
        'gambar',
        'jenis',
        'kondisi',
        'lokasi_penyimpanan',
    ];

    public function getGambarUrlAttribute(): string
    {
        if (str_starts_with($this->gambar, 'images/')) {
            return asset($this->gambar);
        }

        return Storage::disk('public')->url($this->gambar);
    }
}
