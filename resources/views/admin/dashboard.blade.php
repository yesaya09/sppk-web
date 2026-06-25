@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold"><i class="fa-solid fa-gauge text-success"></i> Admin Dashboard</h2>
            <p class="text-muted">Selamat datang kembali, Administrator.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                    <h3 class="fw-bold">{{ $totalVarietas }}</h3>
                    <p class="text-muted mb-0">Total Varietas Padi</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-box bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3 class="fw-bold">{{ $totalKriteria }}</h3>
                    <p class="text-muted mb-0">Total Kriteria</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0">
                <div class="card-body text-center p-4">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="fw-bold">{{ $totalUsers }}</h3>
                    <p class="text-muted mb-0">Pengguna Terdaftar</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
