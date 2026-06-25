@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <!-- Header -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center mt-4">
            <h2 class="fw-bold text-success display-6 mb-3">Cara Kerja Sistem Rekomendasi Varietas Padi</h2>
            <p class="text-muted fs-5" style="line-height: 1.6;">
                Halaman ini menjelaskan bagaimana sistem memberikan rekomendasi varietas padi berdasarkan kondisi lahan dan kebutuhan petani menggunakan metode AHP dan MOORA.
            </p>
        </div>
    </div>

    <!-- Timeline / Stepper -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card glass-card border-0 shadow-lg p-4 p-md-5" style="border-radius: 1.5rem;">
                
                <div class="timeline position-relative ps-4 ps-md-5 border-start border-success border-opacity-25 border-3 ms-2 ms-md-4">
                    
                    <!-- Tahap 1 -->
                    <div class="mb-5 position-relative">
                        <span class="position-absolute translate-middle d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm fw-bold" style="width: 40px; height: 40px; left: -1.75rem; top: 0;">1</span>
                        <div class="ms-4">
                            <h4 class="fw-bold text-dark mb-2">Petani Mengisi Kondisi Lahan</h4>
                            <div class="card border-0 bg-light rounded-4 p-4 mt-3">
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-file-signature text-success fs-3 me-3 mt-1"></i>
                                    <div>
                                        <p class="text-muted mb-0">Petani mengisi kondisi lahan dan kebutuhan budidaya yang dimiliki, seperti tingkat risiko kekeringan, ketersediaan air, target produktivitas, ketahanan terhadap hama, umur panen yang diinginkan, dan kemampuan adaptasi terhadap lingkungan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 2 -->
                    <div class="mb-5 position-relative">
                        <span class="position-absolute translate-middle d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm fw-bold" style="width: 40px; height: 40px; left: -1.75rem; top: 0;">2</span>
                        <div class="ms-4">
                            <h4 class="fw-bold text-dark mb-2">Sistem Menyesuaikan Prioritas Kriteria</h4>
                            <div class="card border-0 bg-light rounded-4 p-4 mt-3">
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-scale-unbalanced text-success fs-3 me-3 mt-1"></i>
                                    <div>
                                        <p class="text-muted mb-2">Setiap kondisi yang dipilih petani akan mempengaruhi tingkat kepentingan masing-masing kriteria. Sistem menggunakan bobot dasar hasil penilaian pakar yang kemudian disesuaikan dengan kebutuhan aktual petani.</p>
                                        <div class="badge bg-success bg-opacity-10 text-success p-2 rounded">
                                            <i class="fa-solid fa-circle-info me-1"></i> Metode AHP digunakan untuk menentukan tingkat kepentingan setiap kriteria.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 3 -->
                    <div class="mb-5 position-relative">
                        <span class="position-absolute translate-middle d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm fw-bold" style="width: 40px; height: 40px; left: -1.75rem; top: 0;">3</span>
                        <div class="ms-4">
                            <h4 class="fw-bold text-dark mb-2">Sistem Mengevaluasi Seluruh Varietas</h4>
                            <div class="card border-0 bg-light rounded-4 p-4 mt-3">
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-magnifying-glass-chart text-success fs-3 me-3 mt-1"></i>
                                    <div>
                                        <p class="text-muted mb-0">Sistem membandingkan seluruh varietas padi yang tersedia berdasarkan data karakteristik masing-masing varietas terhadap kebutuhan yang telah dimasukkan oleh petani.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 4 -->
                    <div class="mb-5 position-relative">
                        <span class="position-absolute translate-middle d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm fw-bold" style="width: 40px; height: 40px; left: -1.75rem; top: 0;">4</span>
                        <div class="ms-4">
                            <h4 class="fw-bold text-dark mb-2">Perhitungan Tingkat Kesesuaian</h4>
                            <div class="card border-0 bg-light rounded-4 p-4 mt-3">
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-calculator text-success fs-3 me-3 mt-1"></i>
                                    <div>
                                        <p class="text-muted mb-2">Metode MOORA digunakan untuk menghitung tingkat kecocokan setiap varietas terhadap kondisi lahan dan kebutuhan petani.</p>
                                        <div class="badge bg-success bg-opacity-10 text-success p-2 rounded">
                                            <i class="fa-solid fa-arrow-trend-up me-1"></i> Semakin tinggi tingkat kecocokan suatu varietas, semakin besar peluang varietas tersebut direkomendasikan oleh sistem.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tahap 5 -->
                    <div class="position-relative">
                        <span class="position-absolute translate-middle d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm fw-bold" style="width: 40px; height: 40px; left: -1.75rem; top: 0;">5</span>
                        <div class="ms-4">
                            <h4 class="fw-bold text-dark mb-2">Menampilkan Rekomendasi</h4>
                            <div class="card border-0 bg-light rounded-4 p-4 mt-3">
                                <div class="d-flex align-items-start">
                                    <i class="fa-solid fa-award text-success fs-3 me-3 mt-1"></i>
                                    <div>
                                        <p class="text-muted mb-2">Sistem menampilkan varietas terbaik sebagai rekomendasi utama beserta beberapa alternatif lain yang masih sesuai dengan kondisi lahan petani.</p>
                                        <div class="badge bg-success bg-opacity-10 text-success p-2 rounded">
                                            <i class="fa-solid fa-check-circle me-1"></i> Setiap rekomendasi dilengkapi alasan pemilihan agar pengguna dapat memahami keunggulan varietas yang direkomendasikan.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row justify-content-center mt-5 pt-3">
        <div class="col-md-6 text-center">
            <h4 class="fw-bold mb-4">Sudah paham bagaimana sistem bekerja?</h4>
            <a href="{{ route('user.hitung') }}" class="btn btn-success btn-lg rounded-pill px-5 py-3 shadow">
                <i class="fa-solid fa-play me-2"></i> Mulai Konsultasi Sekarang
            </a>
        </div>
    </div>

</div>
@endsection
