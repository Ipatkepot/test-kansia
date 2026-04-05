<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    /**
     * INDEX: Menampilkan semua data departemen
     */
    public function index()
    {
        $departements = Departement::all();
        return view('departements.index', compact('departements'));
    }

    /**
     * CREATE: Menampilkan form tambah data
     */
    public function create()
    {
        // Tetap panggil data employee kalau nanti kamu butuh referensi, 
        // tapi tidak wajib dipakai di validasi.
        $employees = Employee::all(); 
        return view('departements.create', compact('employees'));
    }

    /**
     * STORE: Menyimpan data baru ke database
     */
    public function store(Request $request)
    {
        // Validasi diperketat untuk ID, tapi dilonggarkan untuk Manager
        $request->validate([
            'departement_id'   => 'required|unique:departements,departement_id',
            'departement_name' => 'required|string|max:255',
            // PENTING: Cukup string/nullable, jangan pakai 'exists' agar tidak error
            'manager_id'       => 'nullable|string', 
            'location_id'      => 'nullable|string',
        ]);

        Departement::create($request->all());

        return redirect()->route('departements.index')->with('success', 'Departemen berhasil ditambahkan.');
    }

    /**
     * SHOW: Menampilkan detail satu departemen
     */
    public function show($id)
    {
        // Mengambil departemen beserta daftar karyawan yang ada di dalamnya
        $departement = Departement::with('employees')->findOrFail($id);
        return view('departements.show', compact('departement'));
    }

    /**
     * EDIT: Menampilkan form ubah data
     */
    public function edit($id)
    {
        $departement = Departement::findOrFail($id);
        $employees = Employee::all();
        return view('departements.edit', compact('departement', 'employees'));
    }

    /**
     * UPDATE: Memperbarui data di database
     */
    public function update(Request $request, $id)
    {
        $departement = Departement::findOrFail($id);

        $request->validate([
            'departement_name' => 'required|string|max:255',
            'manager_id'       => 'nullable|string', // Bebas tanpa relasi
            'location_id'      => 'nullable|string',
        ]);

        $departement->update($request->all());

        return redirect()->route('departements.index')->with('success', 'Departemen berhasil diperbarui.');
    }

    /**
     * DELETE: Menghapus data
     */
    public function destroy($id)
    {
        $departement = Departement::findOrFail($id);
        
        // Opsional: Tetap jaga keamanan agar departemen tidak dihapus jika ada karyawan di dalamnya
        if ($departement->employees()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus departemen yang masih memiliki karyawan.');
        }

        $departement->delete();

        return redirect()->route('departements.index')->with('success', 'Departemen berhasil dihapus.');
    }
}