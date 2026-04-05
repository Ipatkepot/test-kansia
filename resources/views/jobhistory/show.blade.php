@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-label-secondary py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left me-2"></i> Detail Riwayat Kerja</h5>
                    <span class="badge bg-secondary">Log Entry</span>
                </div>
                
                <div class="card-body pt-4">
                    <div class="text-center mb-4">
                        <div class="avatar-circle bg-label-secondary mx-auto mb-2" style="width: 70px; height: 70px; font-size: 30px;">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-dark">
                            {{ $job_history->employee->first_name ?? 'N/A' }} {{ $job_history->employee->last_name ?? '' }}
                        </h4>
                        <small class="text-muted">ID Karyawan: {{ $job_history->employee_id }}</small>
                    </div>

                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="fa-solid fa-briefcase me-2"></i> Jabatan Saat Itu</span>
                                <span class="fw-bold text-primary">{{ $job_history->job->job_title ?? $job_history->job_id }}</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="fa-solid fa-building me-2"></i> Departemen</span>
                                <span class="fw-bold text-dark">{{ $job_history->departement->departement_name ?? $job_history->departement_id }}</span>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="fa-solid fa-calendar-alt me-2"></i> Periode Masa Kerja</span>
                                <div class="text-end">
                                    <div class="badge bg-label-success">{{ \Carbon\Carbon::parse($job_history->start_date)->format('d M Y') }}</div>
                                    <div class="my-1 text-center text-muted small">sampai</div>
                                    <div class="badge bg-label-danger">{{ \Carbon\Carbon::parse($job_history->end_date)->format('d M Y') }}</div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="fa-solid fa-hourglass-half me-2"></i> Durasi</span>
                                <span class="text-dark">
                                    @php
                                        $start = \Carbon\Carbon::parse($job_history->start_date);
                                        $end = \Carbon\Carbon::parse($job_history->end_date);
                                        echo $start->diffInMonths($end) . ' Bulan';
                                    @endphp
                                </span>
                            </div>
                        </li>
                    </ul>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('job_histories.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fa-solid fa-chevron-left me-1"></i> Kembali
                        </a>
                        <a href="{{ route('job_histories.edit', [$job_history->employee_id, $job_history->start_date]) }}" class="btn btn-warning w-100 text-white">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-label-secondary { background-color: #ebeef0 !important; color: #8592a3 !important; }
    .bg-label-success { background-color: #e8fadf !important; color: #71dd37 !important; }
    .bg-label-danger { background-color: #ffe5e5 !important; color: #ff3e1d !important; }
    .avatar-circle { border-radius: 50%; display: flex; align-items: center; justify-content: center; }
</style>
@endsection