@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary py-3 d-flex align-items-center">
                    <i class="fa-solid fa-user-plus text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Tambah Data Karyawan Baru</h5>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fa-solid fa-circle-exclamation me-2"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">ID Karyawan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-id-card text-primary"></i></span>
                                    <input type="text" name="employee_id" class="form-control" placeholder="EMP01" value="{{ old('employee_id') }}" required>
                                </div>
                                <small class="text-muted small">Format: EMP01 (Primary Key)</small>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Nama Depan</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Budi" value="{{ old('first_name') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Nama Belakang</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Santoso" value="{{ old('last_name') }}" required>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Bergabung (Hire Date)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-calendar-days text-primary"></i></span>
                                    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', date('Y-m-d')) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji (Salary)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text bg-light text-success fw-bold">Rp</span>
                                    <input type="number" step="0.01" name="salary" class="form-control" placeholder="5000000" value="{{ old('salary') }}" required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-primary">Jabatan (Job ID)</label>
                                <select name="job_id" class="form-select border-primary shadow-sm" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach($jobs as $job)
                                        <option value="{{ $job->job_id }}" {{ old('job_id') == $job->job_id ? 'selected' : '' }}>
                                            {{ $job->job_title }} ({{ $job->job_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-primary">Departemen (Dept ID)</label>
                                <select name="departement_id" class="form-select border-primary shadow-sm" required>
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach($departements as $dept)
                                        <option value="{{ $dept->departement_id }}" {{ old('departement_id') == $dept->departement_id ? 'selected' : '' }}>
                                            {{ $dept->departement_name }} ({{ $dept->departement_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold">ID Manager (Atasan)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-user-tie text-secondary"></i></span>
                                    <input type="text" name="manager_id" class="form-control" placeholder="Kosongkan jika Top Manager" value="{{ old('manager_id') }}">
                                </div>
                                <small class="text-muted">Boleh dikosongkan jika tidak punya atasan.</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4">
                            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-xmark me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow fw-bold">
                                <i class="fa-solid fa-check-circle me-1"></i> Simpan Karyawan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection