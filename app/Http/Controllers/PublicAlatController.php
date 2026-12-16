<?php

namespace App\Http\Controllers;

use App\Models\AlatKebersihan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicAlatController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'totalAlat' => AlatKebersihan::count(),
            'jenisAlat' => AlatKebersihan::query()->distinct()->count('jenis'),
            'perluPerhatian' => AlatKebersihan::query()
                ->whereIn('kondisi', ['Rusak', 'Perlu Perbaikan'])
                ->count(),
            'alatTerbaru' => AlatKebersihan::query()->latest('created_at')->take(3)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = AlatKebersihan::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('kondisi', 'like', "%{$search}%")
                    ->orWhere('lokasi_penyimpanan', 'like', "%{$search}%");
            });
        }

        return view('public.inventory', [
            'alat' => $query->latest('created_at')->paginate(6)->withQueryString(),
            'totalAlat' => AlatKebersihan::count(),
            'jenisAlat' => AlatKebersihan::query()->distinct()->count('jenis'),
            'search' => $search,
        ]);
    }

    public function show(AlatKebersihan $alatKebersihan): View
    {
        return view('public.show', ['alat' => $alatKebersihan]);
    }
}
