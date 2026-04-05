@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning py-3 d-flex align-items-center">
                    <i class="fa-solid fa-pen-to-square text-white fs-4 me-2"></i>
                    <h5 class="card-title mb-0 text-white fw-bold">Edit Departemen: {{ $departement->departement_name }}</h5>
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

                    <form action="{{ route('departements.update', $departement->departement_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-dark">ID Departemen</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="text" class="form-control bg-light" value="{{ $departement->departement_id }}" readonly>
                                    <input type="hidden" name="departement_id" value="{{ $departement->departement_id }}">
                                </div>
                                <small class="text-muted small">ID primer tidak dapat diubah.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-dark">Nama Departemen</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="fa-solid fa-building text-warning"></i></span>
                                    <input type="text" name="departement_name" class="form-control" 
                                           value="{{ old('departement_name', $departement->departement_name) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">ID Manager</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="fa-solid fa-user-tie text-secondary"></i></span>
                                <input type="text" name="manager_id" class="form-control" 
                                       placeholder="Contoh: MGR01 atau EMP01" 
                                       value="{{ old('manager_id', $departement->manager_id) }}">
                            </div>
                            <small class="text-muted italic">Sesuai permintaan: Input bebas, tidak terikat tabel Employee.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark">Lokasi ID</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="fa-solid fa-location-dot text-danger"></i></span>
                                <input type="text" name="location_id" class="form-control" 
                                       placeholder="Contoh: LOC01"
                                       value="{{ old('location_id', $departement->location_id) }}">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-4 mt-3">
                            <a href="{{ route('departements.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow text-white fw-bold">
                                <i class="fa-solid fa-save me-1"></i> Update Departemen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection