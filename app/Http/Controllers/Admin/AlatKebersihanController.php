<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatKebersihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class AlatKebersihanController extends Controller
{
    public function index(): View
    {
        $alat = AlatKebersihan::query()->latest('updated_at')->get();

        return view('admin.alat.index', [
            'alat' => $alat,
            'totalAlat' => $alat->count(),
            'jenisAlat' => $alat->pluck('jenis')->unique()->count(),
            'perluPerhatian' => $alat->whereIn('kondisi', ['Rusak', 'Perlu Perbaikan'])->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.alat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['gambar'] = $this->storeImage($request);
        AlatKebersihan::create($validated);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function show(AlatKebersihan $alatKebersihan): View
    {
        return view('admin.alat.show', ['alat' => $alatKebersihan]);
    }

    public function edit(AlatKebersihan $alatKebersihan): View
    {
        return view('admin.alat.edit', ['alat' => $alatKebersihan]);
    }

    public function update(Request $request, AlatKebersihan $alatKebersihan): RedirectResponse
    {
        $validated = $request->validate($this->rules(false));

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        $oldImage = $alatKebersihan->gambar;
        $alatKebersihan->update($validated);

        if (isset($validated['gambar'])) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(AlatKebersihan $alatKebersihan): RedirectResponse
    {
        $gambar = $alatKebersihan->gambar;
        $alatKebersihan->delete();
        Storage::disk('public')->delete($gambar);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil dihapus.');
    }

    public function exportPdf()
    {
        $alat = AlatKebersihan::query()->orderBy('nama_alat')->get();

        return Pdf::loadView('admin.alat.pdf', ['alat' => $alat])
            ->setPaper('a4', 'landscape')
            ->download('laporan-alat-kebersihan.pdf');
    }

    private function rules(bool $imageRequired = true): array
    {
        return [
            'nama_alat' => ['required', 'string', 'max:120'],
            'gambar' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'jenis' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', 'string', 'max:80'],
            'lokasi_penyimpanan' => ['required', 'string', 'max:150'],
        ];
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('gambar')->store('alat-kebersihan', 'public');

        if (! $path) {
            throw new RuntimeException('Gambar alat gagal disimpan.');
        }

        return $path;
    }
}
