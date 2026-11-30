<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminDosenController extends Controller
{
    // Menampilkan daftar dosen
    public function index()
    {
        $dosens = User::where('role', 'dosen')
            ->latest()
            ->get();

        return view('admin.dosen.index', compact('dosens'));
    }

    // Menampilkan form tambah dosen
    public function create()
    {
        return view('admin.dosen.create');
    }

    // Menyimpan akun dosen
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'dosen',
        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Akun dosen berhasil ditambahkan!');
    }

    // Menampilkan form edit dosen
    public function edit($id)
    {
        $dosen = User::where('role', 'dosen')->findOrFail($id);

        return view('admin.dosen.edit', compact('dosen'));
    }

    // Memperbarui akun dosen
    public function update(Request $request, $id)
    {
        $dosen = User::where('role', 'dosen')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($dosen->id),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        $dosen->name = $validated['name'];
        $dosen->email = $validated['email'];

        if (!empty($validated['password'])) {
            $dosen->password = $validated['password'];
        }

        $dosen->save();

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Akun dosen berhasil diperbarui!');
    }

    // Menghapus akun dosen
    public function destroy($id)
    {
        $dosen = User::where('role', 'dosen')->findOrFail($id);

        $dosen->delete();

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Akun dosen berhasil dihapus!');
    }
}