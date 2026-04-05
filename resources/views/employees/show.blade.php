@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <div class="user-avatar-section text-center mt-3">
                        <div class="avatar-circle bg-label-primary mx-auto mb-3" style="width: 100px; height: 100px; font-size: 40px;">
                            {{ strtoupper(substr($employee->first_name, 0, 1)) }}{{ strtoupper(substr($employee->last_name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <h4 class="fw-bold mb-1">{{ $employee->first_name }} {{ $employee->last_name }}</h4>
                            <span class="badge bg-dark px-3 py-2">{{ $employee->job_id }}</span>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-around flex-wrap my-4 py-3 border-top border-bottom">
                        <div class="d-flex align-items-center mt-3 gap-3">
                            <div class="avatar-sm bg-label-success rounded p-2"><i class="fa-solid fa-money-bill-wave"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold text-success">Rp{{ number_format($employee->salary, 0, ',', '.') }}</h6>
                                <small class="text-muted">Gaji Bulanan</small>
                            </div>
                        </div>
                    </div>

                    <h5 class="pb-2 border-bottom mb-4 fw-bold">Informasi Status</h5>
                    <div class="info-container">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <span class="fw-bold text-dark me-2">Employee ID:</span>
                                <span class="text-primary fw-bold">{{ $employee->employee_id }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-bold text-dark me-2">Status Pekerja:</span>
                                <span class="badge bg-label-success">Aktif</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7 col-md-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-sitemap me-2 text-primary"></i> Struktur & Penempatan</h5>
                </div>
                <div class="card-body pt-4">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="p-3 border rounded shadow-none">
                                <small class="text-muted d-block mb-1 text-uppercase fw-bold" style="font-size: 10px;">Departemen</small>
                                <h6 class="mb-0 fw-bold text-dark">
                                    <i class="fa-solid fa-building me-2 text-warning"></i>
                                    {{ $employee->departement->departement_name ?? $employee->departement_id }}
                                </h6>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light shadow-none">
                                <small class="text-muted d-block mb-1 text-uppercase fw-bold" style="font-size: 10px;">Atasan Langsung (Manager ID)</small>
                                <h6 class="mb-0 fw-bold text-dark">
                                    <i class="fa-solid fa-user-tie me-2 text-secondary"></i>
                                    {{ $employee->manager_id ?? 'Tidak memiliki atasan' }}
                                </h6>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="alert alert-primary border-0 d-flex align-items-center mb-0 shadow-sm">
                                <i class="fa-solid fa-calendar-check me-3 fs-4"></i>
                                <div>
                                    <p class="mb-0 fw-bold">Tanggal Resmi Bergabung</p>
                                    <h5 class="mb-0 text-primary fw-bold">
                                        {{ \Carbon\Carbon::parse($employee->hire_date)->format('d F Y') }}
                                    </h5>
                                    <small class="text-muted italic">Masa kerja: {{ \Carbon\Carbon::parse($employee->hire_date)->diffForHumans(null, true) }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mt-2">
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
                <a href="{{ route('employees.edit', $employee->employee_id) }}" class="btn btn-warning px-4 text-white fw-bold rounded-pill shadow">
                    <i class="fa-solid fa-user-pen me-1"></i> Edit Data Karyawan
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-label-primary { background-color: #e7e7ff !important; color: #696cff !important; }
    .bg-label-info { background-color: #d7f5fc !important; color: #03c3ec !important; }
    .bg-label-success { background-color: #e8fadf !important; color: #71dd37 !important; }
    .avatar-circle { border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
    .avatar-sm { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; }
    .badge.bg-dark { background-color: #233446 !important; font-weight: 700; letter-spacing: 1px; }
</style>
@endsection