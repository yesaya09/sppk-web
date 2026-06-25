<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil SPK Pemilihan Varietas Padi</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2d6a4f; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #2d6a4f; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        .table th { background-color: #2d6a4f; color: white; }
        .text-left { text-align: left !important; }
        h4 { color: #2d6a4f; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        .bg-light { background-color: #f9f9f9; }
        .rekomendasi-box { border: 1px solid #2d6a4f; padding: 15px; border-radius: 5px; background-color: #eaf4ed; margin-bottom: 30px;}
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN HASIL REKOMENDASI VARIETAS PADI</h2>
    <p>Sistem Pendukung Keputusan Berbasis SDGs (Metode MOORA)</p>
    <small>Dicetak pada: {{ date('d M Y H:i:s') }} | ID Proses: {{ $hasil->id }}</small>
</div>

<h4>Profil Kondisi Lahan</h4>
<table class="table">
    <tr>
        <th class="text-left" style="width: 50%;">Risiko Kekeringan</th>
        <td>{{ $data['kondisi_lahan']['kekeringan'] }}</td>
    </tr>
    <tr>
        <th class="text-left">Risiko Banjir</th>
        <td>{{ $data['kondisi_lahan']['banjir'] }}</td>
    </tr>
    <tr>
        <th class="text-left">Ketersediaan Air</th>
        <td>{{ $data['kondisi_lahan']['air'] }}</td>
    </tr>
    <tr>
        <th class="text-left">Prioritas Utama</th>
        <td>{{ $data['kondisi_lahan']['prioritas'] ? ucfirst($data['kondisi_lahan']['prioritas']) : 'Tidak ada' }}</td>
    </tr>
</table>

<h4>Kesimpulan Rekomendasi</h4>
<div class="rekomendasi-box">
    <h3>Pilihan Terbaik: {{ $rekomendasi->first()->varietas->nama }}</h3>
    <p><strong>Skor Kesesuaian:</strong> {{ number_format($rekomendasi->first()->nilai_optimasi, 4) }}</p>
    <p><strong>Alasan:</strong> {{ $rekomendasi->first()->alasan }}</p>
</div>

<h4>Peringkat Keseluruhan Varietas</h4>
<table class="table">
    <thead>
        <tr>
            <th>Peringkat</th>
            <th class="text-left">Nama Varietas Padi</th>
            <th>Skor Optimasi (Yi)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekomendasi as $r)
        <tr class="{{ $loop->first ? 'bg-light' : '' }}">
            <td>{{ $r->ranking }}</td>
            <td class="text-left"><strong>{{ $r->varietas->nama }}</strong></td>
            <td>{{ number_format($r->nilai_optimasi, 4) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
