<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;

class PengajuanController extends Controller
{
    // Menampilkan halaman dashboard dan daftar pengajuan
    public function index()
    {
        $pengajuans = Pengajuan::latest()->get();

        return view('pengajuan.index', compact('pengajuans'));
    }

    // Menampilkan form pengajuan judul
    public function create()
    {
        return view('pengajuan.create');
    }

    // Menyimpan pengajuan judul ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Pengajuan::create($validated);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan judul berhasil dikirim!');
    }
}
