<?php

namespace App\Http\Controllers;

use App\Models\JadwalKeretaApi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalKeretaApiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jadwals = JadwalKeretaApi::when($search, function ($query, $search) {
                $query->where('nama_kereta', 'like', "%{$search}%")
                      ->orWhere('stasiun_asal', 'like', "%{$search}%")
                      ->orWhere('stasiun_tujuan', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.jadwal.index', compact('jadwals', 'search'));
    }

    public function create()
    {
        return view('admin.jadwal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar_kereta' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:150'],
            'stasiun_asal' => ['required', 'string', 'max:150'],
            'stasiun_tujuan' => ['required', 'string', 'max:150'],
            'jam_keberangkatan' => ['required'],
            'jam_kedatangan' => ['required'],
        ], [
            'gambar_kereta.image' => 'File harus berupa gambar.',
            'gambar_kereta.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar_kereta.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_kereta.required' => 'Nama kereta wajib diisi.',
            'stasiun_asal.required' => 'Stasiun asal wajib diisi.',
            'stasiun_tujuan.required' => 'Stasiun tujuan wajib diisi.',
            'jam_keberangkatan.required' => 'Jam keberangkatan wajib diisi.',
            'jam_kedatangan.required' => 'Jam kedatangan wajib diisi.',
        ]);

        $namaFile = null;
        if ($request->hasFile('gambar_kereta')) {
            $path = $request->file('gambar_kereta')->store('kereta', 'public');
            $namaFile = basename($path);
        }

        JadwalKeretaApi::create([
            'gambar_kereta' => $namaFile,
            'nama_kereta' => $validated['nama_kereta'],
            'stasiun_asal' => $validated['stasiun_asal'],
            'stasiun_tujuan' => $validated['stasiun_tujuan'],
            'jam_keberangkatan' => $validated['jam_keberangkatan'],
            'jam_kedatangan' => $validated['jam_kedatangan'],
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta api berhasil ditambahkan.');
    }

    public function edit(JadwalKeretaApi $jadwal)
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalKeretaApi $jadwal)
    {
        $validated = $request->validate([
            'gambar_kereta' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_kereta' => ['required', 'string', 'max:150'],
            'stasiun_asal' => ['required', 'string', 'max:150'],
            'stasiun_tujuan' => ['required', 'string', 'max:150'],
            'jam_keberangkatan' => ['required'],
            'jam_kedatangan' => ['required'],
        ], [
            'gambar_kereta.image' => 'File harus berupa gambar.',
            'gambar_kereta.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar_kereta.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_kereta.required' => 'Nama kereta wajib diisi.',
            'stasiun_asal.required' => 'Stasiun asal wajib diisi.',
            'stasiun_tujuan.required' => 'Stasiun tujuan wajib diisi.',
            'jam_keberangkatan.required' => 'Jam keberangkatan wajib diisi.',
            'jam_kedatangan.required' => 'Jam kedatangan wajib diisi.',
        ]);

        $namaFile = $jadwal->gambar_kereta;

        if ($request->hasFile('gambar_kereta')) {
            if ($jadwal->gambar_kereta && Storage::disk('public')->exists('kereta/' . $jadwal->gambar_kereta)) {
                Storage::disk('public')->delete('kereta/' . $jadwal->gambar_kereta);
            }

            $path = $request->file('gambar_kereta')->store('kereta', 'public');
            $namaFile = basename($path);
        }

        $jadwal->update([
            'gambar_kereta' => $namaFile,
            'nama_kereta' => $validated['nama_kereta'],
            'stasiun_asal' => $validated['stasiun_asal'],
            'stasiun_tujuan' => $validated['stasiun_tujuan'],
            'jam_keberangkatan' => $validated['jam_keberangkatan'],
            'jam_kedatangan' => $validated['jam_kedatangan'],
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta api berhasil diperbarui.');
    }

    public function destroy(JadwalKeretaApi $jadwal)
    {
        if ($jadwal->gambar_kereta && Storage::disk('public')->exists('kereta/' . $jadwal->gambar_kereta)) {
            Storage::disk('public')->delete('kereta/' . $jadwal->gambar_kereta);
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Data jadwal kereta api berhasil dihapus.');
    }

    public function exportPdf()
    {
        $jadwals = JadwalKeretaApi::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.jadwal.pdf', compact('jadwals'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('jadwal-kereta-api-' . now()->format('Y-m-d') . '.pdf');
    }
}