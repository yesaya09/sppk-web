@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-scale-balanced text-success"></i> Kelola Bobot AHP (Pakar)</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="fw-bold text-success mb-0">Bobot Saat Ini</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($kriterias as $k)
                            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong>{{ $k->kode }}</strong> - {{ $k->nama }}
                                </div>
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    {{ isset($bobots[$k->id]) ? number_format($bobots[$k->id]->bobot_global * 100, 1) . '%' : '0%' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card glass-card border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-success border-bottom pb-2 mb-4">Matriks Perbandingan Berpasangan</h5>
                    <form action="{{ route('admin.ahp.save') }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle">
                                <tbody>
                                    @php
                                        $comparisons = [];
                                        foreach($kriterias as $i => $k1) {
                                            foreach($kriterias as $j => $k2) {
                                                if ($j > $i) {
                                                    $comparisons[] = [$k1, $k2];
                                                }
                                            }
                                        }
                                    @endphp

                                    @foreach($comparisons as $comp)
                                        <tr>
                                            <td class="text-end fw-semibold" style="width: 35%;">{{ $comp[0]->nama }}</td>
                                            <td class="text-center" style="width: 30%;">
                                                <select name="ahp[{{ $comp[0]->id }}][{{ $comp[1]->id }}]" class="form-select mx-auto" style="max-width: 150px;" required>
                                                    <option value="9">9 - Kiri Mutlak Penting</option>
                                                    <option value="7">7 - Kiri Sangat Penting</option>
                                                    <option value="5">5 - Kiri Lebih Penting</option>
                                                    <option value="3">3 - Kiri Sedikit Penting</option>
                                                    <option value="1" selected>1 - Sama Penting</option>
                                                    <option value="0.3333">1/3 - Kanan Sedikit Penting</option>
                                                    <option value="0.2">1/5 - Kanan Lebih Penting</option>
                                                    <option value="0.1428">1/7 - Kanan Sangat Penting</option>
                                                    <option value="0.1111">1/9 - Kanan Mutlak Penting</option>
                                                </select>
                                            </td>
                                            <td class="text-start fw-semibold" style="width: 35%;">{{ $comp[1]->nama }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
                                <i class="fa-solid fa-calculator"></i> Hitung & Simpan Bobot Global
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
