@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fa-solid fa-users me-2 text-primary"></i> Data Karyawan
            </h5>
            <a href="{{ route('employees.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="fa-solid fa-user-plus me-1"></i> Tambah Karyawan
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle border-top">
                    <thead class="table-light">
                        <tr class="text-uppercase small fw-bold">
                            <th style="width: 10%">Employee ID</th>
                            <th style="width: 25%">Nama Lengkap</th>
                            <th style="width: 10%">Job ID</th>
                            <th style="width: 15%">Hire Date</th>
                            <th style="width: 15%">Salary</th>
                            <th style="width: 10%">Manager ID</th>
                            <th style="width: 10%">Dept ID</th>
                            <th class="text-center" style="width: 5%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                        <tr>
                            <td class="fw-bold text-primary">{{ $emp->employee_id }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3">
                                        {{ strtoupper(substr($emp->first_name, 0, 1)) }}{{ strtoupper(substr($emp->last_name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $emp->first_name }} {{ $emp->last_name }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-dark fw-bold px-2 py-1" style="min-width: 60px; letter-spacing: 0.5px;">
                                    {{ $emp->job_id }}
                                </span>
                            </td>

                            <td>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($emp->hire_date)->format('Y-m-d') }}</span>
                            </td>

                            <td>
                                <span class="fw-bold text-success">
                                    {{ number_format($emp->salary, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="text-secondary fw-medium">{{ $emp->manager_id ?? '-' }}</span>
                            </td>

                            <td>
                                <span class="fw-bold text-dark">{{ $emp->departement_id }}</span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('employees.show', $emp->employee_id) }}" class="btn btn-sm btn-icon btn-label-info shadow-none" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $emp->employee_id) }}" class="btn btn-sm btn-icon btn-label-warning shadow-none" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('employees.destroy', $emp->employee_id) }}" method="POST" onsubmit="return confirm('Hapus data karyawan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-label-danger shadow-none" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-database d-block fs-2 mb-2"></i>
                                Belum ada data karyawan.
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
    /* Styling Avatar Bulat */
    .avatar-circle {
        width: 35px;
        height: 35px;
        background-color: #e7e7ff;
        color: #696cff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        font-size: 12px;
    }

    /* Fix Job ID Badge biar kelihatan jelas */
    .badge.bg-dark {
        background-color: #233446 !important; /* Warna charcoal/gelap */
        color: #ffffff !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Styling Tombol Aksi Custom (Sneat Style) */
    .btn-label-info { background: #d7f5fc; color: #03c3ec; border: none; }
    .btn-label-warning { background: #fff2e2; color: #ffab00; border: none; }
    .btn-label-danger { background: #ffe0db; color: #ff3e1d; border: none; }
    
    .btn-icon { 
        width: 32px; 
        height: 32px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        border-radius: 6px; 
        transition: all 0.2s ease; 
    }
    
    .btn-icon:hover { 
        transform: translateY(-2px);
        filter: brightness(0.9);
    }

    /* Table Hover Effect */
    .table-hover tbody tr:hover {
        background-color: #f9f9f9;
    }
</style>
@endsection