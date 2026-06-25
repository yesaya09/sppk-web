@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-star text-warning"></i> Nilai Alternatif Terhadap Kriteria</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card glass-card border-0">
        <div class="card card-custom p-4">
    <!-- Informasi Skala -->
    <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-25 mb-4">
        <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-circle-info me-2"></i> Panduan Skala Nilai (1 - 5)</h5>
        <div class="row small text-dark">
            <div class="col-md-4 mb-2">
                <strong>Ketahanan Kekeringan, Banjir, Hama:</strong>
                <ul class="mb-0 ps-3">
                    <li>1 = Sangat Rendah (Sangat Rentan)</li>
                    <li>2 = Rendah (Rentan)</li>
                    <li>3 = Sedang (Cukup Tahan)</li>
                    <li>4 = Tinggi (Tahan)</li>
                    <li>5 = Sangat Tinggi (Sangat Tahan)</li>
                </ul>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Kebutuhan Air (Semakin kecil semakin baik):</strong>
                <ul class="mb-0 ps-3">
                    <li>1 = Sangat Rendah (Sangat Irit Air)</li>
                    <li>2 = Rendah (Irit Air)</li>
                    <li>3 = Sedang (Cukup)</li>
                    <li>4 = Tinggi (Boros Air)</li>
                    <li>5 = Sangat Tinggi (Sangat Boros Air)</li>
                </ul>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Umur Panen (Semakin kecil semakin baik):</strong>
                <ul class="mb-0 ps-3">
                    <li>1 = Sangat Cepat (Sangat Genjah)</li>
                    <li>2 = Cepat (Genjah)</li>
                    <li>3 = Sedang</li>
                    <li>4 = Lama (Dalam)</li>
                    <li>5 = Sangat Lama</li>
                </ul>
            </div>
        </div>
        <hr class="border-success opacity-25">
        <div class="small"><strong>Catatan:</strong> Untuk kriteria Produktivitas, Anda dapat mengisinya menggunakan nilai perkiraan Ton/Ha secara langsung atau menggunakan rasio skala. Sistem MOORA akan menormalisasi berapapun besar nilainya.</div>
    </div>

    <form action="{{ url('/admin/nilai/save') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Alternatif (Varietas)</th>
                                @foreach($kriterias as $k)
                                    <th class="text-center" title="{{ $k->nama }}">
                                        {{ $k->kode }}<br>
                                        <small class="fw-normal">{{ $k->tipe == 'benefit' ? '(B)' : '(C)' }}</small>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($varietas as $v)
                            <tr>
                                <td class="fw-medium align-middle bg-light">{{ $v->nama }}</td>
                                @foreach($kriterias as $k)
                                    @php
                                        $key = $v->id . '-' . $k->id;
                                        $val = isset($nilais[$key]) ? $nilais[$key]->nilai : '';
                                    @endphp
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-center" 
                                               name="nilai[{{ $v->id }}][{{ $k->id }}]" value="{{ $val }}" required>
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 text-end bg-light">
                    <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Nilai Alternatif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
