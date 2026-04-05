@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white py-3" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-plus-circle me-2"></i>Tambah Departement Baru</h5>
                </div>
                <div class="card-body p-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('departements.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small uppercase">ID Departement</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-id-badge text-primary"></i></span>
                                <input type="text" name="departement_id" class="form-control @error('departement_id') is-invalid @enderror" placeholder="Contoh: DEP01" value="{{ old('departement_id') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small uppercase">Nama Departement</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-building text-primary"></i></span>
                                <input type="text" name="departement_name" class="form-control @error('departement_name') is-invalid @enderror" placeholder="Contoh: Finance / IT" value="{{ old('departement_name') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ID Manager</label>
                            <input type="text" name="manager_id" class="form-control" placeholder="Contoh: MGR01">
                            <small class="text-muted">Isi manual saja, tidak wajib ada di data Employee.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small uppercase">Lokasi ID</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-location-dot text-primary"></i></span>
                                <input type="text" name="location_id" class="form-control @error('location_id') is-invalid @enderror" placeholder="Contoh: LOC01" value="{{ old('location_id') }}">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('departements.index') }}" class="btn btn-light border px-4 shadow-sm">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm fw-bold">
                                <i class="fa-solid fa-save me-1"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection