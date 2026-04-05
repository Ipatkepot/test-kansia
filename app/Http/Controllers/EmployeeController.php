<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Job;
use App\Models\Departement;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Tampilkan semua data karyawan sesuai schema foto.
     */
    public function index()
    {
        // Eager load job dan departement biar gak berat (N+1 Query)
        $employees = Employee::with(['job', 'departement'])->get();
        return view('employees.index', compact('employees'));
    }

    /**
     * Form tambah karyawan.
     */
    public function create()
    {
        $jobs = Job::all();
        $departements = Departement::all();
        // Mengambil semua karyawan untuk pilihan Manager
        $managers = Employee::all(); 

        return view('employees.create', compact('jobs', 'departements', 'managers'));
    }

    /**
     * Simpan data karyawan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id'    => 'required|unique:employees,employee_id',
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'hire_date'      => 'required|date',
            'job_id'         => 'required|exists:jobs,job_id',
            'salary'         => 'required|numeric|min:0',
            'manager_id'     => 'nullable|string', // String agar bisa input ID manual (MGR01)
            'departement_id' => 'required|exists:departements,departement_id',
            // Email dihapus dari validasi karena tidak digunakan lagi
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    /**
     * Detail satu karyawan.
     */
    public function show(Employee $employee)
    {
        $employee->load(['job', 'departement']);
        return view('employees.show', compact('employee'));
    }

    /**
     * Form edit data karyawan.
     */
    public function edit($id)
    {
        // Cari berdasarkan employee_id
        $employee = Employee::where('employee_id', $id)->firstOrFail();
        
        $jobs = Job::all();
        $departements = Departement::all();
        
        // Ambil semua employee KECUALI dirinya sendiri untuk jadi calon Manager
        $managers = Employee::where('employee_id', '!=', $id)->get(); 

        return view('employees.edit', compact('employee', 'jobs', 'departements', 'managers'));
    }

    /**
     * Update data karyawan.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::where('employee_id', $id)->firstOrFail();

        $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'hire_date'      => 'required|date',
            'job_id'         => 'required|exists:jobs,job_id',
            'salary'         => 'required|numeric|min:0',
            'manager_id'     => 'nullable|string',
            'departement_id' => 'required|exists:departements,departement_id',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    /**
     * Hapus data karyawan.
     */
    public function destroy($id)
    {
        $employee = Employee::where('employee_id', $id)->firstOrFail();
        $employee->delete();
        
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus!');
    }
}