@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning py-3 d-flex align-items-center">
                    <i class="fa-solid fa-pen-to-square text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Edit Jabatan: {{ $job->job_title }}</h5>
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

                    <form action="{{ route('jobs.update', $job->job_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">ID Job</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="text" class="form-control bg-light" value="{{ $job->job_id }}" readonly>
                                    <input type="hidden" name="job_id" value="{{ $job->job_id }}">
                                </div>
                                <small class="text-muted">ID Jabatan tidak dapat diubah.</small>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Nama Jabatan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-signature"></i></span>
                                    <input type="text" name="job_title" class="form-control" 
                                           value="{{ old('job_title', $job->job_title) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji Minimal (Rp)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="min_salary" class="form-control" 
                                           value="{{ old('min_salary', $job->min_salary) }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji Maksimal (Rp)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="max_salary" class="form-control" 
                                           value="{{ old('max_salary', $job->max_salary) }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-2">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-xmark me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow text-white fw-bold">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Update Jabatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection