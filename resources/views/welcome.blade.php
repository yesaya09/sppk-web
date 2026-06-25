@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row align-items-center hero-section">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <span class="badge bg-success bg-opacity-25 text-success px-3 py-2 rounded-pill mb-3 fw-semibold">
                <i class="fa-solid fa-leaf"></i> Agroindustri Modern Berbasis SDGs
            </span>
            <h1 class="display-4 fw-bold text-dark mb-4">Sistem Pendukung Keputusan <span class="text-success">Pemilihan Varietas Padi</span></h1>
            <p class="lead text-muted mb-4">
                Adaptif terhadap Risiko Perubahan Iklim menggunakan metode <strong>AHP-MOORA</strong>. Temukan varietas padi terbaik berdasarkan kondisi lahan dan prioritas Anda.
            </p>
            <div class="d-flex gap-3">
                <a href="{{ route('register') }}" class="btn btn-lg px-4 rounded-pill shadow-sm" style="background-color: #1b4332; color: #ffffff; border: 2px solid #1b4332;">
                    Daftar Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-success btn-lg px-4 rounded-pill bg-white text-success" style="border: 2px solid #1b4332; color: #1b4332 !important;">
                    Login
                </a>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <!-- A placeholder illustration. For real project, use an actual image -->
            <div class="glass-card p-5 d-inline-block position-relative">
                <div class="position-absolute top-0 start-0 translate-middle p-3 bg-white rounded-circle shadow">
                    <i class="fa-solid fa-cloud-sun text-warning fs-3"></i>
                </div>
                <div class="position-absolute bottom-0 end-0 translate-middle p-3 bg-white rounded-circle shadow">
                    <i class="fa-solid fa-droplet text-info fs-3"></i>
                </div>
                <i class="fa-solid fa-seedling text-success" style="font-size: 10rem; filter: drop-shadow(0 10px 15px rgba(45,106,79,0.3));"></i>
            </div>
        </div>
    </div>

    <div id="cara-kerja" class="row mt-5 pt-5 text-center">
        <h2 class="fw-bold mb-5">Bagaimana Sistem Ini Bekerja?</h2>
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100 p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h4 class="fw-bold">1. Input Kondisi Lahan</h4>
                <p class="text-muted">Masukkan profil lahan Anda seperti risiko kekeringan, risiko banjir, dan ketersediaan air untuk menyesuaikan preferensi rekomendasi.</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100 p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h4 class="fw-bold">2. Penyesuaian Bobot Pakar</h4>
                <p class="text-muted">Sistem secara cerdas menyesuaikan bobot dasar kepakaran (AHP) dengan kondisi lahan Anda secara dinamis di latar belakang.</p>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="glass-card h-100 p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fa-solid fa-ranking-star"></i>
                </div>
                <h4 class="fw-bold">3. Metode MOORA</h4>
                <p class="text-muted">Sistem akan melakukan perangkingan varietas padi secara objektif untuk merekomendasikan varietas yang paling optimal untuk Anda.</p>
            </div>
        </div>
    </div>
</div>
@endsection
