<?php

namespace App\Http\Controllers;

use App\Models\Job; // Pastikan menggunakan huruf kapital J jika modelnya Job.php
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Menampilkan daftar semua jabatan.
     */
    public function index()
    {
        $jobs = Job::all();
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Menampilkan form untuk membuat jabatan baru.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Menyimpan data jabatan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|unique:jobs,job_id|max:10',
            'job_title' => 'required|max:35',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
        ], [
            'max_salary.gte' => 'Gaji maksimal tidak boleh lebih kecil dari gaji minimal.'
        ]);

        Job::create($request->all());

        return redirect()->route('jobs.index')->with('success', 'Jabatan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu jabatan.
     */
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    /**
     * Menampilkan form edit jabatan.
     */
    public function edit(Job $job)
    {
        return view('jobs.edit', compact('job'));
    }

    /**
     * Memperbarui data jabatan di database.
     */
    public function update(Request $request, Job $job)
    {
        $request->validate([
            'job_title' => 'required|max:35',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
        ]);

        $job->update($request->all());

        return redirect()->route('jobs.index')->with('success', 'Jabatan berhasil diperbarui!');
    }

    /**
     * Menghapus data jabatan.
     */
    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Jabatan berhasil dihapus!');
    }
}