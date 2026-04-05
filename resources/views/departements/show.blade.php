@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white fw-bold">
                        <i class="fa-solid fa-building me-2"></i> Detail Departemen
                    </h5>
                    <div class="btn-group">
                        <a href="{{ route('departements.edit', $departement->departement_id) }}" class="btn btn-sm btn-warning fw-bold text-white shadow-sm">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">ID Departemen</label>
                                <h5 class="mb-0 fw-bold text-primary">{{ $departement->departement_id }}</h5>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Nama Departemen</label>
                                <h5 class="mb-0 fw-bold text-dark">{{ $departement->departement_name }}</h5>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 border rounded border-primary-subtle">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Manager ID / Nama</label>
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-user-tie me-2 text-primary"></i>
                                    <h5 class="mb-0 fw-bold">{{ $departement->manager_id ?? 'N/A' }}</h5>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 border rounded border-secondary-subtle">
                                <label class="text-muted small text-uppercase fw-bold d-block mb-1">Lokasi ID</label>
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-location-dot me-2 text-danger"></i>
                                    <h5 class="mb-0 fw-bold">{{ $departement->location_id ?? '-' }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-start mt-5 border-top pt-3">
                        <a href="{{ route('departements.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection