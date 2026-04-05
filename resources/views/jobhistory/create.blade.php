@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary py-3 d-flex align-items-center">
                    <i class="fa-solid fa-clock-rotate-left text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Catat Riwayat Jabatan Baru</h5>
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

                    <form action="{{ route('jobhistory.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Karyawan</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <select name="employee_id" class="form-select" required>
                                    <option value="">-- Pilih Karyawan --</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->employee_id }}" {{ old('employee_id') == $emp->employee_id ? 'selected' : '' }}>
                                            {{ $emp->first_name }} {{ $emp->last_name }} (ID: {{ $emp->employee_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-calendar-day"></i></span>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Selesai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-calendar-check"></i></span>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                                </div>
                                <small class="text-muted italic">Harus setelah tanggal mulai.</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Jabatan (Job)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-briefcase"></i></span>
                                    <select name="job_id" class="form-select" required>
                                        <option value="">-- Pilih Jabatan --</option>
                                        @foreach($jobs as $job)
                                            <option value="{{ $job->job_id }}" {{ old('job_id') == $job->job_id ? 'selected' : '' }}>
                                                {{ $job->job_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Departemen</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
                                    <select name="departement_id" class="form-select" required>
                                        <option value="">-- Pilih Departemen --</option>
                                        @foreach($departements as $dept)
                                            <option value="{{ $dept->departement_id }}" {{ old('departement_id') == $dept->departement_id ? 'selected' : '' }}>
                                                {{ $dept->departement_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-2">
                            <a href="{{ route('jobhistory.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow">
                                <i class="fa-solid fa-save me-1"></i> Simpan Riwayat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection