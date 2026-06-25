@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-list-check text-success"></i> Data Kriteria</h2>
    </div>

    <div class="card glass-card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Tipe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary">{{ $k->kode }}</span></td>
                            <td class="fw-medium">{{ $k->nama }}</td>
                            <td>
                                @if($k->tipe == 'benefit')
                                    <span class="badge badge-benefit"><i class="fa-solid fa-arrow-up"></i> Benefit</span>
                                @else
                                    <span class="badge badge-cost"><i class="fa-solid fa-arrow-down"></i> Cost</span>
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
@endsection
