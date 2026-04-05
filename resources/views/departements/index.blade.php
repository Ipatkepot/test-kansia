@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-building me-2 text-primary"></i> Data Departement
            </h5>
            <a href="{{ route('departements.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="fa-solid fa-plus me-1"></i> Tambah Departemen
            </a>
        </div>

        @if(session('success'))
            <div class="mx-4 mt-3 alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold text-muted">ID</th>
                            <th class="fw-bold text-muted">Nama Departemen</th>
                            <th class="fw-bold text-muted">Manager</th>
                            <th class="fw-bold text-muted">Lokasi</th>
                            <th class="fw-bold text-muted text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($departements as $dept)
                        <tr>
                            <td><span class="badge bg-label-secondary">#{{ $dept->departement_id }}</span></td>
                            <td><span class="fw-bold text-dark">{{ $dept->departement_name }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-label-info me-2" style="width: 30px; height: 30px; font-size: 10px;">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <span>{{ $dept->manager_id ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <i class="fa-solid fa-location-dot text-danger me-1 small"></i> 
                                {{ $dept->location_id ?? '-' }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('departements.show', $dept->departement_id) }}" 
                                       class="btn btn-sm btn-icon btn-label-info shadow-none" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('departements.edit', $dept->departement_id) }}" 
                                       class="btn btn-sm btn-icon btn-label-warning shadow-none" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('departements.destroy', $dept->departement_id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus departemen ini?')">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-label-danger shadow-none" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template-free/assets/img/illustrations/page-misc-error-light.png" height="100" class="mb-3">
                                <p class="text-muted">Data departemen masih kosong.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling khusus tombol aksi agar konsisten dengan Sneat */
    .btn-label-info { background: #d7f5fc; color: #03c3ec; border: none; }
    .btn-label-warning { background: #fff2e2; color: #ffab00; border: none; }
    .btn-label-danger { background: #ffe0db; color: #ff3e1d; border: none; }
    .btn-label-info:hover { background: #03c3ec; color: #fff; }
    .btn-label-warning:hover { background: #ffab00; color: #fff; }
    .btn-label-danger:hover { background: #ff3e1d; color: #fff; }
    
    .btn-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; }
    .avatar-circle { border-radius: 50%; display: flex; align-items: center; justify-content: center; }
</style>
@endsection