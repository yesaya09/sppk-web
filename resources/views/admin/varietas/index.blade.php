@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-success mb-0"><i class="fa-solid fa-seedling me-2"></i>Kelola Varietas Padi</h3>
    <button class="btn btn-success rounded-pill shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="fa-solid fa-plus me-1"></i> Tambah Varietas
    </button>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table table-hover datatable align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Gambar</th>
                    <th width="20%">Nama Varietas</th>
                    <th width="15%">Asal / Tahun</th>
                    <th width="25%">Deskripsi</th>
                    <th width="10%">Status</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($varietas as $v)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($v->gambar)
                            <img src="{{ asset('storage/' . $v->gambar) }}" alt="{{ $v->nama }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-light text-muted d-flex align-items-center justify-content-center border rounded" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-image fa-2x opacity-50"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold fs-6">{{ $v->nama }}</td>
                    <td>
                        <div class="small">
                            <strong>Asal:</strong> {{ $v->asal_varietas ?? '-' }}<br>
                            <strong>Tahun:</strong> {{ $v->tahun_rilis ?? '-' }}
                        </div>
                    </td>
                    <td class="text-muted small">{{ Str::limit($v->deskripsi, 50) }}</td>
                    <td>
                        @if($v->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group shadow-sm">
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#showModal{{ $v->id }}" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $v->id }}" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form action="{{ route('admin.varietas.toggle', $v->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-{{ $v->status == 'aktif' ? 'warning' : 'success' }}" title="{{ $v->status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fa-solid fa-{{ $v->status == 'aktif' ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Show Modal -->
                <div class="modal fade" id="showModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold text-success">Detail Varietas: {{ $v->nama }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center p-4">
                                @if($v->gambar)
                                    <img src="{{ asset('storage/' . $v->gambar) }}" alt="{{ $v->nama }}" class="img-fluid rounded shadow-sm mb-4" style="max-height: 250px; object-fit: cover;">
                                @else
                                    <div class="bg-light text-muted d-flex align-items-center justify-content-center border rounded mb-4 mx-auto" style="height: 200px; max-width: 300px;">
                                        <div class="text-center">
                                            <i class="fa-solid fa-image fa-3x mb-2 opacity-50"></i>
                                            <p class="mb-0">Tidak ada gambar</p>
                                        </div>
                                    </div>
                                @endif
                                
                                <h4 class="fw-bold">{{ $v->nama }}</h4>
                                <div class="row text-start mt-4">
                                    <div class="col-6 mb-2"><strong>Tahun Rilis:</strong> <br>{{ $v->tahun_rilis ?? 'Tidak diketahui' }}</div>
                                    <div class="col-6 mb-2"><strong>Asal Varietas:</strong> <br>{{ $v->asal_varietas ?? 'Tidak diketahui' }}</div>
                                    <div class="col-6 mb-2"><strong>Produktivitas:</strong> <br>{{ $v->produktivitas ?? '-' }}</div>
                                    <div class="col-6 mb-2"><strong>Umur Panen:</strong> <br>{{ $v->umur_panen ?? '-' }}</div>
                                    <div class="col-12 mt-2">
                                        <strong>Deskripsi:</strong>
                                        <p class="text-muted mt-1">{{ $v->deskripsi ?? 'Belum ada deskripsi.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal{{ $v->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-light border-0">
                                <h5 class="modal-title fw-bold text-success">Edit Varietas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('admin.varietas.update', $v->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body px-4">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Nama Varietas <span class="text-danger">*</span></label>
                                            <input type="text" name="nama" class="form-control" value="{{ $v->nama }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Upload Gambar Baru</label>
                                            <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                            <small class="form-text text-muted">Abaikan jika tidak ingin mengubah gambar. Max: 2MB.</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Asal Varietas</label>
                                            <input type="text" name="asal_varietas" class="form-control" value="{{ $v->asal_varietas }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Tahun Rilis</label>
                                            <input type="text" name="tahun_rilis" class="form-control" value="{{ $v->tahun_rilis }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Produktivitas</label>
                                            <input type="text" name="produktivitas" class="form-control" value="{{ $v->produktivitas }}" placeholder="Misal: 6-8 Ton/Ha">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Umur Panen</label>
                                            <input type="text" name="umur_panen" class="form-control" value="{{ $v->umur_panen }}" placeholder="Misal: 115 Hari">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label fw-semibold">Deskripsi</label>
                                            <textarea name="deskripsi" class="form-control" rows="4">{{ $v->deskripsi }}</textarea>
                                        </div>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold">Tambah Varietas Padi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.varietas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Varietas <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Inpari 42" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Upload Gambar</label>
                            <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            <small class="form-text text-muted">Format: JPG, PNG, WEBP. Maks: 2MB.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Asal Varietas</label>
                            <input type="text" name="asal_varietas" class="form-control" placeholder="Contoh: Balitbangtan">
                        </div>
                                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tahun Rilis</label>
                            <input type="text" name="tahun_rilis" class="form-control" placeholder="Contoh: 2018">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Produktivitas</label>
                            <input type="text" name="produktivitas" class="form-control" placeholder="Contoh: 6-8 Ton/Ha">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Umur Panen</label>
                            <input type="text" name="umur_panen" class="form-control" placeholder="Contoh: 115 Hari">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Deskripsi Lanjut</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan keunggulan varietas ini..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4">Simpan Varietas</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
