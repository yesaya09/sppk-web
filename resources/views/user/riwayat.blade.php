@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-success"><i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Konsultasi</h2>
            <p class="text-muted mb-0">Catatan rekomendasi varietas padi berdasarkan kondisi lahan yang pernah Anda inputkan sebelumnya.</p>
        </div>
        @if($riwayats->count() > 0)
        <div>
            <button class="btn btn-outline-danger rounded-pill fw-semibold shadow-sm" onclick="confirmClearAll()">
                <i class="fa-solid fa-trash-can me-1"></i> Hapus Semua Riwayat
            </button>
            <form id="form-clear-all" action="{{ route('user.riwayat.clear') }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        </div>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card glass-card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($riwayats->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3" width="5%">No</th>
                            <th class="py-3" width="15%">Tanggal</th>
                            <th class="py-3" width="35%">Kondisi Input Lahan</th>
                            <th class="py-3" width="25%">Rekomendasi Utama</th>
                            <th class="py-3 text-center px-4" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayats as $idx => $r)
                            @php
                                $dataJson = json_decode($r->data_json, true);
                                $inputs = $dataJson['input_user'] ?? [];
                                $rekomendasiUtama = App\Models\Rekomendasi::where('hasil_perhitungan_id', $r->id)->orderBy('ranking', 'asc')->first();
                            @endphp
                            <tr>
                                <td class="px-4 text-muted">{{ $riwayats->firstItem() + $idx }}</td>
                                <td class="fw-semibold">{{ \Carbon\Carbon::parse($r->created_at)->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    <div class="small text-muted" style="line-height: 1.4;">
                                        @if(count($inputs) > 0)
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Produktivitas">Prod: {{ $inputs['Produktivitas'] ?? '-' }}</span>
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Kekeringan">Kering: {{ $inputs['Kekeringan'] ?? '-' }}</span>
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Banjir">Banjir: {{ $inputs['Banjir'] ?? '-' }}</span>
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Hama">Hama: {{ $inputs['Hama & Penyakit'] ?? '-' }}</span>
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Umur">Umur: {{ $inputs['Umur Panen'] ?? '-' }}</span>
                                            <span class="badge bg-light text-dark border me-1 mb-1" title="Air">Air: {{ $inputs['Ketersediaan Air'] ?? '-' }}</span>
                                        @else
                                            <span class="text-secondary fst-italic">Format Lama (Prioritas Tunggal)</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($rekomendasiUtama && $rekomendasiUtama->varietas)
                                        <div class="d-flex align-items-center gap-2">
                                            @if($rekomendasiUtama->varietas->gambar)
                                                <img src="{{ asset('storage/' . $rekomendasiUtama->varietas->gambar) }}" class="rounded shadow-sm" style="width: 35px; height: 35px; object-fit: cover;">
                                            @else
                                                <div class="bg-success text-white rounded d-inline-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="fa-solid fa-seedling small"></i>
                                                </div>
                                            @endif
                                            <span class="fw-bold text-success">{{ $rekomendasiUtama->varietas->nama }}</span>
                                        </div>
                                    @else
                                        <span class="text-danger fst-italic">Data tidak ditemukan</span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <a href="{{ route('user.hasil', $r->id) }}" class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm" title="Lihat Hasil">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" onclick="confirmDelete({{ $r->id }})" title="Hapus Riwayat">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                    <form id="form-delete-{{ $r->id }}" action="{{ route('user.riwayat.delete', $r->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-top">
                {{ $riwayats->links('pagination::bootstrap-5') }}
            </div>
            @else
            <div class="text-center p-5">
                <i class="fa-solid fa-folder-open fa-4x text-success opacity-25 mb-3"></i>
                <h5 class="text-muted fw-bold">Belum Ada Riwayat Konsultasi</h5>
                <p class="text-secondary">Anda belum pernah melakukan perhitungan. Silakan mulai konsultasi untuk mendapatkan rekomendasi.</p>
                <a href="{{ route('user.hitung') }}" class="btn btn-success rounded-pill px-4 shadow mt-2">Mulai Konsultasi</a>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Riwayat konsultasi ini akan dihapus dari daftar Anda.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-delete-' + id).submit();
            }
        });
    }

    function confirmClearAll() {
        Swal.fire({
            title: 'Hapus Semua Riwayat?',
            text: "Ini akan menghapus SELURUH riwayat konsultasi Anda. Tindakan ini tidak dapat dibatalkan.",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Bersihkan Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-clear-all').submit();
            }
        });
    }
</script>
@endsection
