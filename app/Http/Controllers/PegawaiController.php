<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('meja')->get();
        $mejaCount = Meja::withCount('pegawai')->get();
        return view('pegawai.index', compact('pegawai', 'mejaCount'));
    }

    public function create()
    {
        $meja = Meja::all();
        return view('pegawai.tambah', compact('meja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'nomor' => 'required|numeric',
            'meja_id' => 'nullable|exists:meja,id',
        ]);

        Pegawai::create($validated);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan bos!');
    }

    public function edit(Pegawai $pegawai)
    {
        $meja = Meja::all();
        return view('pegawai.edit', compact('pegawai', 'meja'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'nomor' => 'required|numeric',
            'meja_id' => 'nullable|exists:meja,id',
        ]);

        $pegawai->update($validated);
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diubah!');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus!');
    }
}