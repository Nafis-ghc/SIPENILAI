@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">🔍 Audit Kelengkapan & Konsistensi Data</h4>
        <small class="text-muted">Pemeriksaan otomatis (deterministik) terhadap roster siswa, kelengkapan nilai, anomali skor, dan bobot penilaian · Diperiksa: {{$summary['checked_at']}}</small>
    </div>
    <a href="{{route('audit.index')}}" class="btn btn-outline-primary btn-sm">🔄 Jalankan Ulang Pemeriksaan</a>
</div>

<div class="row g-3 mb-4 text-center">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <small class="text-muted">Total Temuan</small>
            <div class="fs-2 fw-bold">{{$summary['total_findings']}}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-danger">
            <small class="text-muted">Prioritas Tinggi</small>
            <div class="fs-2 fw-bold text-danger">{{$summary['high']}}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <small class="text-muted">Prioritas Sedang</small>
            <div class="fs-2 fw-bold text-warning">{{$summary['medium']}}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <small class="text-muted">Prioritas Rendah</small>
            <div class="fs-2 fw-bold text-info">{{$summary['low']}}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    @if(empty($findings))
        <div class="alert alert-success mb-0">
            ✅ Tidak ada anomali atau kekurangan data yang terdeteksi pada lingkup akses Anda.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 110px;">Prioritas</th>
                        <th style="width: 160px;">Kategori</th>
                        <th>Temuan & Penjelasan</th>
                        <th style="width: 150px;" class="text-end">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($findings as $f)
                    @php
                        $sevBadge = match($f['severity']) {
                            'high'   => 'danger',
                            'medium' => 'warning text-dark',
                            default  => 'info text-dark',
                        };
                        $sevLabel = match($f['severity']) {
                            'high'   => 'Tinggi',
                            'medium' => 'Sedang',
                            default  => 'Rendah',
                        };
                    @endphp
                    <tr>
                        <td><span class="badge bg-{{$sevBadge}}">{{$sevLabel}}</span></td>
                        <td><span class="badge bg-secondary">{{$f['category']}}</span></td>
                        <td>
                            <div class="fw-semibold">{{$f['title']}}</div>
                            <small class="text-muted">{{$f['description']}}</small>
                        </td>
                        <td class="text-end">
                            @if($f['action_url'])
                                <a href="{{$f['action_url']}}" class="btn btn-sm btn-outline-primary">{{$f['action_label'] ?? 'Buka'}}</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
