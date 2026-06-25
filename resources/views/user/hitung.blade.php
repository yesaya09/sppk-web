@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-success">Input Profil Lahan & Kebutuhan</h2>
        <p class="text-muted fs-5">Silakan pilih kondisi lahan dan preferensi yang paling mendekati keadaan sebenarnya agar sistem dapat memberikan rekomendasi varietas padi yang lebih akurat.</p>
    </div>

    <form action="{{ route('user.hitung.moora') }}" method="POST">
        @csrf
        
        <!-- Kondisi Lahan -->
        <div class="card glass-card border-0 mb-4 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold text-success border-bottom pb-3 mb-4"><i class="fa-solid fa-list-check me-2"></i> Kriteria Penilaian</h4>
                
                <div class="row g-4">
                    <!-- Produktivitas -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Target Produktivitas
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoProd" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c1_produktivitas" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Target...</option>
                            <option value="Sangat Tinggi">Sangat Tinggi</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                        </select>
                        <div class="collapse mt-2" id="infoProd">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Sangat Tinggi:</strong> Menginginkan hasil panen maksimal (potensi di atas 8 Ton/Ha).</li>
                                    <li><strong>Tinggi:</strong> Fokus pada hasil panen yang tinggi namun stabil (6-8 Ton/Ha).</li>
                                    <li><strong>Sedang:</strong> Produktivitas standar sudah cukup, fokus pada ketahanan lingkungan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Risiko Kekeringan -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Risiko Kekeringan
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoKekeringan" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c2_kekeringan" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Risiko...</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                        <div class="collapse mt-2" id="infoKekeringan">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Tinggi:</strong> Sering mengalami kekurangan air. Sumber air terbatas/curah hujan tak menentu.</li>
                                    <li><strong>Sedang:</strong> Kadang mengalami kekurangan air pada masa tertentu.</li>
                                    <li><strong>Rendah:</strong> Lahan hampir selalu memiliki pasokan air yang cukup.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Risiko Banjir -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Risiko Banjir
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoBanjir" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c3_banjir" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Risiko...</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                        <div class="collapse mt-2" id="infoBanjir">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Tinggi:</strong> Lahan sering tergenang banjir dalam waktu cukup lama saat musim hujan.</li>
                                    <li><strong>Sedang:</strong> Sesekali mengalami genangan air sementara.</li>
                                    <li><strong>Rendah:</strong> Lahan jarang atau hampir tidak pernah tergenang banjir.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Hama & Penyakit -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Risiko Hama & Penyakit
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoHama" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c4_hama" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Risiko...</option>
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                        <div class="collapse mt-2" id="infoHama">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Tinggi:</strong> Wilayah endemik hama (wereng, tikus) atau penyakit (hawar daun, tungro).</li>
                                    <li><strong>Sedang:</strong> Kadang terjadi serangan hama/penyakit namun masih bisa dikendalikan.</li>
                                    <li><strong>Rendah:</strong> Lingkungan relatif aman dari serangan hama dan penyakit yang merugikan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Umur Panen -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Target Umur Panen
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoUmur" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c5_umur" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Target...</option>
                            <option value="Cepat">Cepat</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Tidak Diprioritaskan">Tidak Diprioritaskan</option>
                        </select>
                        <div class="collapse mt-2" id="infoUmur">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Cepat:</strong> Membutuhkan varietas genjah agar bisa segera panen (menghindari kekeringan/mengejar musim tanam).</li>
                                    <li><strong>Sedang:</strong> Membutuhkan waktu standar untuk pematangan normal.</li>
                                    <li><strong>Tidak Diprioritaskan:</strong> Waktu panen bukan menjadi masalah.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Ketersediaan Air -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold fs-5 d-flex align-items-center">
                            Ketersediaan Air
                            <button type="button" class="btn btn-link text-success p-0 ms-2" data-bs-toggle="collapse" data-bs-target="#infoAir" title="Lihat Penjelasan">
                                <i class="fa-solid fa-circle-info fs-5"></i>
                            </button>
                        </label>
                        <select name="c6_air" class="form-select form-select-lg mb-2 border-success border-opacity-50" required>
                            <option value="">Pilih Ketersediaan...</option>
                            <option value="Melimpah">Melimpah</option>
                            <option value="Cukup">Cukup</option>
                            <option value="Terbatas">Terbatas</option>
                        </select>
                        <div class="collapse mt-2" id="infoAir">
                            <div class="card card-body bg-success bg-opacity-10 border-0 text-dark small rounded-4 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    <li><strong>Terbatas:</strong> Sumber air sulit diperoleh, sangat bergantung pada hujan. (Sistem akan memprioritaskan varietas dengan kebutuhan air rendah).</li>
                                    <li><strong>Cukup:</strong> Air tersedia namun dapat berkurang pada periode tertentu.</li>
                                    <li><strong>Melimpah:</strong> Irigasi tersedia sepanjang musim tanpa hambatan.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow fs-5">
                <i class="fa-solid fa-calculator me-2"></i> Proses Rekomendasi
            </button>
        </div>
    </form>
</div>
@endsection
