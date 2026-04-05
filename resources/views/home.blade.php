@extends('layouts.app')

@section('content')
<style>
    /* Global Softness & Glassmorphism */
    .card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        background: #ffffff;
    }
    
    .card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 20px rgba(105, 108, 255, 0.15) !important;
    }

    /* Greeting Card dengan Efek Cahaya */
    .greeting-card {
        background: linear-gradient(135deg, #696cff 0%, #3f42ff 100%);
        position: relative;
        overflow: hidden;
    }

    .greeting-card::before {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    /* Statistik Progres */
    .progress-custom {
        height: 8px;
        border-radius: 10px;
        background: #eeeeee;
    }

    /* Badge & Icon Styling */
    .icon-box {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.2rem;
    }

    /* Quick Action List Hover */
    .action-item {
        padding: 12px;
        border-radius: 12px;
        transition: background 0.2s;
        cursor: pointer;
    }
    .action-item:hover {
        background: #f8f9ff;
    }

    .text-gradient {
        background: linear-gradient(to right, #696cff, #3f42ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y py-4">
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card greeting-card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-sm-7 text-white">
                            <h4 class="fw-bold mb-2">Halo, {{ Auth::user()?->name }}! 👋</h4>
                            <p class="mb-4 opacity-75">Sistem HRM siap membantu Anda mengelola data karyawan dan departemen dengan lebih efisien hari ini.</p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('employees.index') }}" class="btn btn-light text-primary fw-bold shadow-sm px-4">List Karyawan</a>
                                <button class="btn btn-outline-light border-2 px-4">Laporan</button>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center mt-3 mt-sm-0">
                            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template-free/assets/img/illustrations/man-with-laptop-light.png" height="150" alt="Sneat Illustration">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="row">
                <div class="col-6 mb-4">
                    <div class="card shadow-sm h-100 border-start border-primary border-5">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Departemen</div>
                            <h4 class="fw-bold mb-0 text-gradient">{{\App\Models\Departement::count()}}</h4>
                            <div class="mt-2 text-success small"><i class="fa-solid fa-check-circle"></i> Terorganisir</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-4">
                    <div class="card shadow-sm h-100 border-start border-warning border-5">
                        <div class="card-body">
                            <div class="text-muted small mb-1">Karyawan</div>
                            <h4 class="fw-bold mb-0 text-gradient">{{\App\Models\Employee::count()}}</h4>
                            <div class="mt-2 text-primary small"><i class="fa-solid fa-user-check"></i> Aktif</div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            <div class="icon-box bg-label-info"><i class="fa-solid fa-briefcase"></i></div>
                            <div>
                                <div class="small text-muted">Total Lowongan</div>
                                <h5 class="fw-bold mb-0">{{\App\Models\Job::count()}} Posisi</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Estimasi Budget Gaji</h5>
                    <a href="{{ route('jobs.index') }}" class="btn btn-sm btn-label-primary">Lihat Detail</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle px-3">
                        <thead class="text-muted small uppercase">
                            <tr>
                                <th>Jabatan</th>
                                <th>Rentang Gaji</th>
                                <th>Beban Anggaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\Job::limit(4)->get() as $job)
                            <tr>
                                <td><span class="fw-semibold text-dark">{{ $job->job_title }}</span></td>
                                <td class="small">Rp{{ number_format($job->min_salary/1000000, 1) }}jt - Rp{{ number_format($job->max_salary/1000000, 1) }}jt</td>
                                <td style="width: 30%;">
                                    <div class="progress progress-custom">
                                        <div class="progress-bar bg-primary" style="width: {{ rand(40, 90) }}%"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Navigasi Cepat</h5>
                    
                    <a href="{{ route('employees.create') }}" class="text-decoration-none text-dark">
                        <div class="action-item d-flex align-items-center gap-3 mb-2">
                            <div class="icon-box bg-label-success"><i class="fa-solid fa-plus"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Tambah Karyawan</h6>
                                <p class="small text-muted mb-0">Input staff baru ke sistem</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('departements.create') }}" class="text-decoration-none text-dark">
                        <div class="action-item d-flex align-items-center gap-3 mb-2">
                            <div class="icon-box bg-label-primary"><i class="fa-solid fa-building-circle-check"></i></div>
                            <div>
                                <h6 class="mb-0 fw-bold">Buka Departemen</h6>
                                <p class="small text-muted mb-0">Buat struktur divisi baru</p>
                            </div>
                        </div>
                    </a>

                    <div class="action-item d-flex align-items-center gap-3">
                        <div class="icon-box bg-label-secondary"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        <div>
                            <h6 class="mb-0 fw-bold">Job History</h6>
                            <p class="small text-muted mb-0">Lihat log mutasi jabatan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection