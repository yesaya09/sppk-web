@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold"><i class="fa-solid fa-house text-success"></i> Dashboard Pengguna</h2>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}.</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center">
            <div class="glass-card p-5 hero-section">
                <i class="fa-solid fa-calculator text-success mb-3" style="font-size: 3rem;"></i>
                <h3 class="fw-bold">Mulai Perhitungan Baru</h3>
                <p class="text-muted mb-4">Cari tahu varietas padi mana yang paling cocok dengan kondisi lahan Anda menggunakan metode AHP-MOORA.</p>
                <a href="{{ route('user.hitung') }}" class="btn btn-success btn-lg rounded-pill px-5 shadow-sm">Mulai Hitung <i class="fa-solid fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <h4 class="fw-bold mb-3"><i class="fa-solid fa-clock-rotate-left text-success"></i> Riwayat Perhitungan Terakhir</h4>
            @if($riwayats->count() > 0)
                <div class="card glass-card border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Rekomendasi Utama</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($riwayats as $r)
                                        @php
                                            $best = \App\Models\Rekomendasi::where('hasil_perhitungan_id', $r->id)->orderBy('ranking', 'asc')->first();
                                        @endphp
                                    <tr>
                                        <td>{{ $r->created_at->format('d M Y H:i') }}</td>
                                        <td class="fw-bold text-success">{{ $best ? $best->varietas->nama : '-' }}</td>
                                        <td>
                                            <a href="{{ route('user.hasil', $r->id) }}" class="btn btn-sm btn-outline-success rounded-pill">Lihat Detail</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-light border border-success border-opacity-25 rounded-3">
                    Belum ada riwayat perhitungan. Silakan mulai perhitungan baru.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
