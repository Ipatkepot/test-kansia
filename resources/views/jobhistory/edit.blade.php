@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning py-3 d-flex align-items-center">
                    <i class="fa-solid fa-clock-rotate-left text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Edit Riwayat Jabatan</h5>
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

                    <form action="{{ route('jobhistory.update', [$job_history->employee_id, $job_history->start_date]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Karyawan</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $job_history->employee->first_name }} {{ $job_history->employee->last_name }} (ID: {{ $job_history->employee_id }})" readonly>
                                <input type="hidden" name="employee_id" value="{{ $job_history->employee_id }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-calendar-day text-muted"></i></span>
                                    <input type="date" name="start_date" class="form-control bg-light" 
                                           value="{{ old('start_date', $job_history->start_date) }}" readonly>
                                </div>
                                <small class="text-muted italic">Tanggal mulai tidak dapat diubah.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Selesai</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-calendar-check"></i></span>
                                    <input type="date" name="end_date" class="form-control" 
                                           value="{{ old('end_date', $job_history->end_date) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Jabatan (Job)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-briefcase"></i></span>
                                    <select name="job_id" class="form-select" required>
                                        @foreach($jobs as $job)
                                            <option value="{{ $job->job_id }}" 
                                                {{ (old('job_id', $job_history->job_id) == $job->job_id) ? 'selected' : '' }}>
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
                                        @foreach($departements as $dept)
                                            <option value="{{ $dept->departement_id }}" 
                                                {{ (old('departement_id', $job_history->departement_id) == $dept->departement_id) ? 'selected' : '' }}>
                                                {{ $dept->departement_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-2">
                            <a href="{{ route('job_histories.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-xmark me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow text-white fw-bold">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Perbarui Riwayat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection