@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-label-info py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-circle-info me-2"></i> Detail Jabatan</h5>
                    <span class="badge bg-info">ID: {{ $job->job_id }}</span>
                </div>
                
                <div class="card-body pt-4">
                    <div class="text-center mb-4">
                        <div class="avatar-circle bg-label-info mx-auto mb-2" style="width: 80px; height: 80px; font-size: 35px;">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-dark">{{ $job->job_title }}</h3>
                        <span class="badge rounded-pill bg-label-secondary uppercase tracking-wider">Struktur Organisasi</span>
                    </div>

                    <div class="row mt-4 g-3">
                        <div class="col-6">
                            <div class="p-3 border rounded bg-light text-center">
                                <small class="text-muted d-block mb-1">Gaji Minimal</small>
                                <h5 class="fw-bold text-dark mb-0">Rp{{ number_format($job->min_salary, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded bg-light text-center">
                                <small class="text-muted d-block mb-1">Gaji Maksimal</small>
                                <h5 class="fw-bold text-primary mb-0">Rp{{ number_format($job->max_salary, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-label-secondary me-3"><i class="fa-solid fa-users-gear"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Total Pemegang Jabatan</h6>
                                <p class="small text-muted mb-0">{{ \App\Models\Employee::where('job_id', $job->job_id)->count() }} Karyawan</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-0">
                            <div class="icon-box bg-label-secondary me-3"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Terakhir Diperbarui</h6>
                                <p class="small text-muted mb-0">{{ $job->updated_at ? $job->updated_at->diffForHumans() : '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-5">
                        <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('jobs.edit', $job->job_id) }}" class="btn btn-warning w-100 text-white fw-bold">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit Jabatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-label-info { background-color: #d7f5fc !important; color: #03c3ec !important; }
    .avatar-circle { border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .icon-box { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
</style>
@endsection