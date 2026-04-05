@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary py-3 d-flex align-items-center">
                    <i class="fa-solid fa-briefcase text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Tambah Jabatan (Job) Baru</h5>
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

                    <form action="{{ route('jobs.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">ID Job</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-fingerprint"></i></span>
                                    <input type="text" name="job_id" class="form-control" placeholder="AD_PRES" value="{{ old('job_id') }}" required>
                                </div>
                                <small class="text-muted">Gunakan kode singkat (String).</small>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-semibold">Nama Jabatan</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-signature"></i></span>
                                    <input type="text" name="job_title" class="form-control" placeholder="President" value="{{ old('job_title') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji Minimal (Rp)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="min_salary" class="form-control" placeholder="20000000" value="{{ old('min_salary') }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Gaji Maksimal (Rp)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="max_salary" class="form-control" placeholder="40000000" value="{{ old('max_salary') }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-2">
                            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow">
                                <i class="fa-solid fa-paper-plane me-1"></i> Simpan Jabatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection