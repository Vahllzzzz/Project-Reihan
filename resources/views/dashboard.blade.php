@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name ?? 'Pengguna' }} 👋</p>
    </div>

    <!-- Statistik Card -->
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-primary fs-2">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Jumlah Murid</h6>
                        <h4 class="mb-0 fw-bold">120</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-success fs-2">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Jumlah Guru</h6>
                        <h4 class="mb-0 fw-bold">15</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="me-3 text-warning fs-2">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Kelas</h6>
                        <h4 class="mb-0 fw-bold">8</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik / Data -->
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title mb-3">Aktivitas Terbaru</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">📚 Siswa baru ditambahkan ke kelas X IPA 1</li>
                <li class="list-group-item">🧑‍🏫 Guru <strong>Pak Dimas</strong> menginput nilai</li>
                <li class="list-group-item">🏫 Data kelas diperbarui oleh admin</li>
            </ul>
        </div>
    </div>
</div>
@endsection
