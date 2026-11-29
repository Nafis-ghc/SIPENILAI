@extends('layouts.app')
@section('content')

<div class="row g-3 mb-4">
    @foreach($summary as $k => $v)
    <div class="col-md">
        <div class="card p-3">
            <div class="text-muted text-capitalize small">{{$k}}</div>
            <div class="fs-2 fw-bold">{{$v}}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card p-4">
    <h5 class="fw-bold mb-3">🏫 Monitoring Konsolidasi Unit Sekolah</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Sekolah</th>
                    <th>Jenjang</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-center">Mapel</th>
                    <th class="text-center">Penilaian</th>
                    <th class="text-center">Dikunci</th>
                    <th class="text-center">Rapor Final</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schools as $s)
                <tr>
                    <td><strong>{{$s->name}}</strong></td>
                    <td><span class="badge bg-primary">{{$s->level}}</span></td>
                    <td class="text-center">{{number_format($s->default_kkm ?? 70, 0)}}</td>
                    <td class="text-center">{{$s->students_count}}</td>
                    <td class="text-center">{{$s->subjects_count}}</td>
                    <td class="text-center">{{$s->assessments_count}}</td>
                    <td class="text-center">{{$s->locked_count}}</td>
                    <td class="text-center">{{$s->reports_count}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
