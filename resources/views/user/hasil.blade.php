@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-success"><i class="fa-solid fa-square-poll-vertical me-2"></i>Hasil Rekomendasi</h2>
            <p class="text-muted mb-0">Perhitungan selesai. Berikut adalah varietas padi yang paling cocok untuk lahan Anda.</p>
        </div>
        <div>
            <button class="btn btn-outline-success rounded-pill fw-semibold shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#detailPerhitunganModal">
                <i class="fa-solid fa-magnifying-glass-chart me-1"></i> Lihat Detail Perhitungan
            </button>
            <a href="{{ route('user.hasil.pdf', $hasil->id) }}" class="btn btn-success rounded-pill fw-semibold shadow-sm">
                <i class="fa-solid fa-file-pdf me-1"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <!-- Pemenang Utama -->
    @if($rekomendasi->count() > 0)
        @php $best = $rekomendasi->first(); @endphp
        <div class="row mb-5">
            <div class="col-12">
                <div class="card glass-card border-0 bg-success text-white shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-4 text-center p-4">
                            @if($best->varietas->gambar)
                                <img src="{{ asset('storage/' . $best->varietas->gambar) }}" alt="{{ $best->varietas->nama }}" class="img-fluid rounded-circle shadow-lg border border-4 border-white mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-white text-success rounded-circle d-inline-flex align-items-center justify-content-center shadow mb-3" style="width: 200px; height: 200px;">
                                    <i class="fa-solid fa-seedling fa-5x"></i>
                                </div>
                            @endif
                            <h4 class="fw-light mb-1">Rekomendasi Utama</h4>
                            <h1 class="display-5 fw-bold mb-0">{{ $best->varietas->nama }}</h1>
                            <div class="mt-2 badge bg-warning text-dark fs-6 rounded-pill px-3 py-2 shadow-sm">
                                <i class="fa-solid fa-star me-1"></i> Sangat Sesuai (Rekomendasi Utama)
                            </div>
                        </div>
                        <div class="col-md-8 p-4 p-md-5 bg-white text-dark h-100" style="border-top-left-radius: 2rem; border-bottom-left-radius: 2rem;">
                            <h4 class="fw-bold text-success mb-3">Informasi Varietas</h4>
                            <div class="row mb-4">
                                <div class="col-sm-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-tractor fs-4 text-success mt-1 me-3"></i>
                                        <div>
                                            <strong class="d-block text-muted small text-uppercase">Produktivitas</strong>
                                            <span class="fw-semibold">{{ $best->varietas->produktivitas ?? 'Data belum tersedia' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fa-solid fa-clock fs-4 text-success mt-1 me-3"></i>
                                        <div>
                                            <strong class="d-block text-muted small text-uppercase">Umur Panen</strong>
                                            <span class="fw-semibold">{{ $best->varietas->umur_panen ?? 'Data belum tersedia' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <p class="text-muted mb-0" style="text-align: justify;">{{ $best->varietas->deskripsi ?? 'Tidak ada deskripsi detail untuk varietas ini.' }}</p>
                                </div>
                            </div>

                            <hr class="border-success opacity-25">

                            <h5 class="fw-bold text-success mb-3">Mengapa varietas ini direkomendasikan?</h5>
                            <div class="row g-2">
                                @php 
                                    $reasons = explode('|', $best->alasan); 
                                @endphp
                                @foreach($reasons as $reason)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-2 rounded bg-success bg-opacity-10 text-success fw-medium small">
                                        <i class="fa-solid fa-check-circle me-2"></i> {{ trim($reason) }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Alternatif Lainnya -->
    <h4 class="fw-bold text-dark mb-3">Alternatif Lainnya</h4>
    <div class="card glass-card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3" width="10%">Peringkat</th>
                            <th class="py-3" width="30%">Nama Varietas</th>
                            <th class="py-3" width="40%">Karakteristik Kunci</th>
                            <th class="py-3 text-end px-4" width="20%">Tingkat Kesesuaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekomendasi->skip(1) as $r)
                            <tr>
                                <td class="px-4 fw-bold text-muted fs-5">#{{ $r->ranking }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($r->varietas->gambar)
                                            <img src="{{ asset('storage/' . $r->varietas->gambar) }}" class="rounded shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <div class="bg-light text-success rounded d-inline-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                                <i class="fa-solid fa-seedling"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <span class="fw-semibold fs-6 d-block">{{ $r->varietas->nama }}</span>
                                            <span class="text-muted small">{{ $r->varietas->asal_varietas ?? 'Lokal' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php 
                                        $altReasons = explode('|', $r->alasan); 
                                    @endphp
                                    <ul class="list-unstyled mb-0 small text-muted">
                                        @foreach(array_slice($altReasons, 0, 2) as $reason)
                                            <li><i class="fa-solid fa-check text-success me-1"></i> {{ trim($reason) }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="text-end px-4 fw-semibold">
                                    @if($r->ranking <= 3)
                                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Sesuai (Alternatif Baik)</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">Cukup Sesuai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Perhitungan -->
<div class="modal fade" id="detailPerhitunganModal" tabindex="-1" aria-labelledby="detailPerhitunganLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold" id="detailPerhitunganLabel"><i class="fa-solid fa-calculator me-2"></i> Transparansi Perhitungan AHP-MOORA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                
                <!-- Tahap 1: Input User -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 1: Preferensi Input Pengguna</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered bg-white shadow-sm">
                        <thead class="table-success">
                            <tr>
                                @foreach($data['input_user'] as $key => $val)
                                    <th>{{ $key }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach($data['input_user'] as $key => $val)
                                    <td>{{ $val ?? '-' }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Tahap 2: Bobot AHP -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 2: Pembobotan AHP & Penyesuaian</h5>
                <p class="small text-muted">Bobot dasar pakar (AHP) dimodifikasi berdasarkan preferensi input pengguna secara proporsional (+0% s.d +20%), kemudian direnormalisasi sehingga total tetap 100%.</p>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered bg-white shadow-sm text-center">
                        <thead class="table-success">
                            <tr>
                                <th>Kriteria</th>
                                <th>Sifat (Tipe)</th>
                                <th>Bobot AHP Asli (Pakar)</th>
                                <th>Bobot Akhir (Setelah Penyesuaian)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriterias as $k)
                            <tr>
                                <td class="text-start">{{ $k->nama }} ({{ $k->kode }})</td>
                                <td>{{ ucfirst($k->tipe) }}</td>
                                <td>{{ number_format($data['ahp']['original_weights'][$k->id] ?? 0, 4) }}</td>
                                <td class="fw-bold text-primary">{{ number_format($data['ahp']['adjusted_weights'][$k->id] ?? 0, 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tahap 3: Matriks Keputusan (X) -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 3: Matriks Keputusan (X)</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm bg-white shadow-sm text-center">
                        <thead class="table-success">
                            <tr>
                                <th rowspan="2" class="align-middle text-start">Varietas Alternatif</th>
                                <th colspan="{{ count($kriterias) }}">Kriteria</th>
                            </tr>
                            <tr>
                                @foreach($kriterias as $k)
                                    <th>{{ $k->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($varietas as $v)
                            <tr>
                                <td class="text-start">{{ $v->nama }}</td>
                                @foreach($kriterias as $k)
                                    <td>{{ number_format($data['moora']['decision'][$v->id][$k->id] ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tahap 4: Normalisasi MOORA -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 4: Matriks Normalisasi (MOORA)</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm bg-white shadow-sm text-center">
                        <thead class="table-success">
                            <tr>
                                <th class="text-start">Varietas Alternatif</th>
                                @foreach($kriterias as $k)
                                    <th>{{ $k->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($varietas as $v)
                            <tr>
                                <td class="text-start">{{ $v->nama }}</td>
                                @foreach($kriterias as $k)
                                    <td>{{ number_format($data['moora']['normalized'][$v->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tahap 5: Normalisasi x Bobot -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 5: Matriks Ternormalisasi Terbobot</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-sm bg-white shadow-sm text-center">
                        <thead class="table-success">
                            <tr>
                                <th class="text-start">Varietas Alternatif</th>
                                @foreach($kriterias as $k)
                                    <th>{{ $k->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($varietas as $v)
                            <tr>
                                <td class="text-start">{{ $v->nama }}</td>
                                @foreach($kriterias as $k)
                                    <td>{{ number_format($data['moora']['weighted'][$v->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tahap 6 & 7: Nilai Yi dan Ranking -->
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2">Tahap 6 & 7: Perhitungan Nilai Yi & Ranking Akhir</h5>
                <p class="small text-muted">Nilai Yi didapatkan dari pengurangan total nilai kriteria Benefit dengan total nilai kriteria Cost (Yi = Σ Benefit - Σ Cost).</p>
                <div class="table-responsive mb-2">
                    <table class="table table-bordered bg-white shadow-sm text-center align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>Peringkat</th>
                                <th class="text-start">Nama Varietas</th>
                                <th>Nilai Optimasi (Yi)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rekomendasi as $r)
                            <tr class="{{ $loop->first ? 'table-warning fw-bold' : '' }}">
                                <td>{{ $r->ranking }}</td>
                                <td class="text-start">{{ $r->varietas->nama }}</td>
                                <td>{{ number_format($r->nilai_optimasi, 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer border-0 bg-white">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
