<?php

namespace App\Http\Controllers;

use App\Models\JadwalPertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JadwalPertandinganController extends Controller
{
    /**
     * Menampilkan seluruh data jadwal
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $jadwal = JadwalPertandingan::when($search, function ($query) use ($search) {

            $query->where('nama_event', 'like', "%{$search}%")
                ->orWhere('cabang_olahraga', 'like', "%{$search}%")
                ->orWhere('tempat', 'like', "%{$search}%")
                ->orWhere('penanggung_jawab', 'like', "%{$search}%");

        })
        ->latest()
        ->paginate(5)
        ->withQueryString();

        return view('jadwal.index', compact('jadwal'));
    }

    /**
     * Form tambah jadwal
     */
    public function create()
    {
        return view('jadwal.create');
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|file',
            'nama_event' => 'required',
            'cabang_olahraga' => 'required',
            'tanggal' => 'required',
            'tempat' => 'required',
            'penanggung_jawab' => 'required',
            'deskripsi' => 'required',
        ]);

        $gambar = $request->file('gambar')->store('jadwal', 'public');

        JadwalPertandingan::create([
            'gambar'             => $gambar,
            'nama_event'         => $request->nama_event,
            'cabang_olahraga'    => $request->cabang_olahraga,
            'tanggal'            => $request->tanggal,
            'tempat'             => $request->tempat,
            'penanggung_jawab'   => $request->penanggung_jawab,
            'deskripsi'          => $request->deskripsi,
        ]);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    /**
     * Detail jadwal
     */
    public function show(JadwalPertandingan $jadwal)
    {
        return view('jadwal.show', compact('jadwal'));
    }

    /**
     * Form edit
     */
    public function edit(JadwalPertandingan $jadwal)
    {
        return view('jadwal.edit', compact('jadwal'));
    }

    /**
     * Update data
     */
    public function update(Request $request, JadwalPertandingan $jadwal)
    {
        $request->validate([
            'nama_event'         => 'required|max:255',
            'cabang_olahraga'    => 'required|max:100',
            'tanggal'            => 'required|date',
            'tempat'             => 'required|max:255',
            'penanggung_jawab'   => 'required|max:255',
            'deskripsi'          => 'required',
            'gambar'             => 'nullable|file',
        ]);

        $data = [
            'nama_event'         => $request->nama_event,
            'cabang_olahraga'    => $request->cabang_olahraga,
            'tanggal'            => $request->tanggal,
            'tempat'             => $request->tempat,
            'penanggung_jawab'   => $request->penanggung_jawab,
            'deskripsi'          => $request->deskripsi,
        ];

        if ($request->hasFile('gambar')) {

            if ($jadwal->gambar && Storage::disk('public')->exists($jadwal->gambar)) {
                Storage::disk('public')->delete($jadwal->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('jadwal', 'public');
        }

        $jadwal->update($data);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }

    /**
     * Hapus data
     */
    public function destroy(JadwalPertandingan $jadwal)
    {
        if ($jadwal->gambar && Storage::disk('public')->exists($jadwal->gambar)) {
            Storage::disk('public')->delete($jadwal->gambar);
        }

        $jadwal->delete();

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}