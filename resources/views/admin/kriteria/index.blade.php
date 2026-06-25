@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-success mb-0"><i class="fa-solid fa-list-check me-2"></i>Kelola Kriteria</h3>
    <button class="btn btn-success rounded-pill shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="fa-solid fa-plus me-1"></i> Tambah Kriteria
    </button>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-hover datatable align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Kode</th>
                    <th width="20%">Nama Kriteria</th>
                    <th width="10%">Tipe</th>
                    <th width="35%">Deskripsi</th>
                    <th width="10%">Status</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kriterias as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ $k->kode }}</span></td>
                    <td class="fw-semibold">{{ $k->nama }}</td>
                    <td>
                        @if($k->tipe == 'benefit')
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Benefit</span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Cost</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ Str::limit($k->deskripsi, 50) }}</td>
                    <td>
                        @if($k->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group shadow-sm">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $k->id }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form action="{{ route('admin.kriteria.toggle', $k->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-{{ $k->status == 'aktif' ? 'warning' : 'success' }}" title="{{ $k->status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fa-solid fa-{{ $k->status == 'aktif' ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold text-success">Edit Kriteria</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.kriteria.update', $k->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kode Kriteria</label>
                                        <input type="text" name="kode" class="form-control" value="{{ $k->kode }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama Kriteria</label>
                                        <input type="text" name="nama" class="form-control" value="{{ $k->nama }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Tipe Kriteria</label>
                                        <select name="tipe" class="form-select" required>
                                            <option value="benefit" {{ $k->tipe == 'benefit' ? 'selected' : '' }}>Benefit</option>
                                            <option value="cost" {{ $k->tipe == 'cost' ? 'selected' : '' }}>Cost</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="3">{{ $k->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Kriteria</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: C1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kriteria</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Produktivitas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe Kriteria</label>
                        <select name="tipe" class="form-select" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="benefit">Benefit (Semakin besar semakin baik)</option>
                            <option value="cost">Cost (Semakin kecil semakin baik)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4">Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
