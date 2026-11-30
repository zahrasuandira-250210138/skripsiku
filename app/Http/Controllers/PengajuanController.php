<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengajuan;

class PengajuanController extends Controller
{
    // Menampilkan daftar pengajuan sesuai role pengguna
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 401);

        if ($user->role === 'dosen') {
            $pengajuans = Pengajuan::latest()->get();
        } else {
            $pengajuans = $user->pengajuans()->latest()->get();
        }

        return view('pengajuan.index', compact('pengajuans'));
    }

    // Menampilkan form pengajuan untuk mahasiswa
    public function create(Request $request)
    {
        abort_unless($request->user()?->role === 'mahasiswa', 403);

        return view('pengajuan.create');
    }

    // Menampilkan detail pengajuan
    public function show(Request $request, $id)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $pengajuan = Pengajuan::with('riwayatStatuses')
            ->findOrFail($id);

        // Mahasiswa hanya boleh melihat pengajuannya sendiri
        if ($user->role === 'mahasiswa') {
            abort_unless($pengajuan->user_id === $user->id, 403);
        }

        return view('pengajuan.show', compact('pengajuan'));
    }

    // Menyimpan pengajuan dengan ID akun mahasiswa
    public function store(Request $request)
    {
        abort_unless($request->user()?->role === 'mahasiswa', 403);

        $validated = $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $request->user()->pengajuans()->create($validated);

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan judul berhasil dikirim!');
    }

    // Mengubah status pengajuan dan menyimpan riwayat perubahan
    public function updateStatus(Request $request, $id)
    {
        abort_unless($request->user()?->role === 'dosen', 403);

        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Ditolak',
            'catatan_dosen' => 'nullable|string',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        // Menyimpan status sebelumnya
        $statusLama = $pengajuan->status;

        // Menyimpan perubahan dan riwayat dalam satu transaksi
        DB::transaction(function () use ($pengajuan, $validated, $statusLama) {

            $pengajuan->update($validated);

            $pengajuan->riwayatStatuses()->create([
                'status_sebelumnya' => $statusLama,
                'status_baru' => $validated['status'],
                'catatan_dosen' => $validated['catatan_dosen'] ?? null,
            ]);
        });

        return redirect()
            ->route('pengajuan.show', $id)
            ->with(
                'success',
                'Status pengajuan berhasil diperbarui dan riwayat berhasil disimpan!'
            );
    }
}
