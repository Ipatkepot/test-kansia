@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning py-3 d-flex align-items-center">
                    <i class="fa-solid fa-user-pen text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Edit Profil Karyawan</h5>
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

                    <form action="{{ route('employees.update', $employee->employee_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">ID Karyawan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-lock"></i></span>
                                    <input type="text" class="form-control bg-light" value="{{ $employee->employee_id }}" readonly>
                                    <input type="hidden" name="employee_id" value="{{ $employee->employee_id }}">
                                </div>
                                <small class="text-muted italic">ID bersifat permanen.</small>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Tanggal Bergabung</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-calendar-day"></i></span>
                                    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Depan</label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Belakang</label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Jabatan Saat Ini</label>
                                <select name="job_id" class="form-select" required>
                                    @foreach($jobs as $job)
                                        <option value="{{ $job->job_id }}" {{ old('job_id', $employee->job_id) == $job->job_id ? 'selected' : '' }}>
                                            {{ $job->job_title }} ({{ $job->job_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Penempatan Departemen</label>
                                <select name="departement_id" class="form-select" required>
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach($departements as $dept)
                                        <option value="{{ $dept->departement_id }}" {{ old('departement_id', $employee->departement_id) == $dept->departement_id ? 'selected' : '' }}>
                                            {{ $dept->departement_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji (Salary)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="salary" class="form-control fw-bold text-success" value="{{ old('salary', $employee->salary) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Atasan (Manager)</label>
                                <select name="manager_id" class="form-select">
                                    <option value="">-- Tanpa Atasan --</option>
                                    @foreach($managers as $mgr)
                                        <option value="{{ $mgr->employee_id }}" {{ old('manager_id', $employee->manager_id) == $mgr->employee_id ? 'selected' : '' }}>
                                            {{ $mgr->first_name }} {{ $mgr->last_name }} ({{ $mgr->employee_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-3">
                            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                                <i class="fa-solid fa-xmark me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow text-white fw-bold rounded-pill">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Perbarui Data Karyawan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Bikin input focus warnanya kuning biar senada sama tombol */
    .form-control:focus, .form-select:focus {
        border-color: #df990f;
        box-shadow: 0 0 0 0.25rem rgba(255, 171, 0, 0.25);
    }
    .rounded-pill { border-radius: 50rem !important; }
    .italic { font-style: italic; font-size: 0.85rem; }
</style>
@endsection