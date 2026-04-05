<?php

namespace App\Http\Controllers;

use App\Models\Job_History; // Sesuaikan dengan nama file modelmu
use App\Models\Employee;
use App\Models\Job;
use App\Models\Departement;
use Illuminate\Http\Request;

class JobHistoryController extends Controller
{
    /**
     * Menampilkan daftar riwayat pekerjaan.
     */
    public function index()
    {
        // Gunakan eager loading (with) agar tidak berat saat load data relasi
        $jobHistories = Job_History::with(['employee', 'job', 'departement'])->get();
        return view('jobhistory.index', compact('jobHistories'));
    }

    /**
     * Menampilkan form tambah riwayat.
     */
    public function create()
    {
        $employees = Employee::all();
        $jobs = Job::all();
        $departements = Departement::all();
        
        return view('jobhistory.create', compact('employees', 'jobs', 'departements'));
    }

    /**
     * Menyimpan riwayat pekerjaan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id'   => 'required|exists:employees,employee_id',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after:start_date',
            'job_id'        => 'required|exists:jobs,job_id',
            'departement_id'=> 'required|exists:departements,departement_id',
        ], [
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai.'
        ]);

        Job_history::create($request->all());

        return redirect()->route('jobhistory.index')->with('success', 'Riwayat jabatan berhasil dicatat!');
    }

    /**
     * Menampilkan detail riwayat.
     */
    public function show(Job_history $job_history)
    {
        return view('jobhistory.show', compact('job_history'));
    }

    /**
     * Menampilkan form edit riwayat.
     */
    public function edit(Job_history $job_history)
    {
        $employees = Employee::all();
        $jobs = Job::all();
        $departements = Departement::all();

        return view('jobhistory.edit', compact('job_history', 'employees', 'jobs', 'departements'));
    }

    /**
     * Memperbarui data riwayat.
     */
    public function update(Request $request, Job_history $job_history)
    {
        $request->validate([
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after:start_date',
            'job_id'        => 'required|exists:jobs,job_id',
            'departement_id'=> 'required|exists:departements,departement_id',
        ]);

        $job_history->update($request->all());

        return redirect()->route('jobhistory.index')->with('success', 'Riwayat jabatan berhasil diperbarui!');
    }

    /**
     * Menghapus riwayat.
     */
    public function destroy(Job_history $job_history)
    {
        $job_history->delete();
        return redirect()->route('jobhistory.index')->with('success', 'Data riwayat berhasil dihapus!');
    }
}