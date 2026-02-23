<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{

    public function index(Request $request)
    {
        // Ambil data karyawan yang sudah aktif atau tidak aktif
        $karyawans = Karyawan::query();

        // Jika ada query pencarian, filter berdasarkan nama
        if ($request->has('search')) {
            $karyawans = $karyawans->where('nama', 'like', '%' . $request->search . '%');
        }

        // Ambil data karyawan yang sudah aktif
        $karyawans = $karyawans->get();

        // Ambil data karyawan yang sudah dihapus (soft deleted)
        $deletedKaryawans = Karyawan::onlyTrashed()->get();

        return view('karyawan.index', compact('karyawans', 'deletedKaryawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawan,email',
            'telepon' => 'nullable|string|max:15',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')->store('uploads/karyawan', 'public');
        }

        Karyawan::create($validatedData);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $karyawan = Karyawan::withTrashed()->findOrFail($id);
        return view('karyawan.show', compact('karyawan'));
    }


    public function restore($id)
    {
        $karyawan = Karyawan::onlyTrashed()->findOrFail($id);
        $karyawan->restore();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dipulihkan.');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('karyawan.edit', compact('karyawan'));
    }


    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|unique:karyawan,email,' . $karyawan->id,
            'telepon' => 'nullable|string|max:15',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($karyawan->foto && file_exists(storage_path('app/public/' . $karyawan->foto))) {
                unlink(storage_path('app/public/' . $karyawan->foto));
            }

            $validatedData['foto'] = $request->file('foto')->store('uploads/karyawan', 'public');
        }

        $karyawan->update($validatedData);
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
