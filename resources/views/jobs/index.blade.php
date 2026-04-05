@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-briefcase me-2 text-primary"></i> Master Data Jabatan
            </h5>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary rounded-pill px-4">
                <i class="fa-solid fa-plus me-1"></i> Tambah Job
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold">ID Job</th>
                            <th class="fw-bold">Nama Jabatan</th>
                            <th class="fw-bold">Gaji Minimal</th>
                            <th class="fw-bold">Gaji Maksimal</th>
                            <th class="fw-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                        <tr>
                            <td><span class="badge bg-label-primary">{{ $job->job_id }}</span></td>
                            <td><span class="fw-bold text-dark">{{ $job->job_title }}</span></td>
                            <td>Rp{{ number_format($job->min_salary, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($job->max_salary, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('jobs.edit', $job->job_id) }}" class="btn btn-sm btn-icon btn-label-warning shadow-none">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('jobs.destroy', $job->job_id) }}" method="POST" onsubmit="return confirm('Hapus jabatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-label-danger shadow-none">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada data jabatan tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-label-warning { background: #fff2e2; color: #ffab00; border: none; }
    .btn-label-danger { background: #ffe0db; color: #ff3e1d; border: none; }
    .btn-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
</style>
@endsection