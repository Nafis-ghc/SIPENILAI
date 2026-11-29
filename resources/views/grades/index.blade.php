@extends('layouts.app')
@section('content')

{{-- Filter Bar --}}
<div class="card p-3 mb-3">
    <form method="get" action="{{route('gradebook')}}" class="row g-2 align-items-end">
        @if(!auth()->user()->school_id)
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Jenjang / Sekolah</label>
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Sekolah</option>
                @foreach($schools as $sch)
                    <option value="{{$sch->id}}" @selected(request('school_id') == $sch->id)>
                        {{$sch->name}} ({{$sch->level}})
                    </option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Kelas</label>
            <select name="class_name" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($availableClasses as $cls)
                    <option value="{{$cls}}" @selected(request('class_name') === $cls)>{{$cls}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            <a href="{{route('gradebook')}}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

{{-- Weight validity warning --}}
@if(!$weightsValid)
    <div class="alert alert-warning">
        ⚠️ Total bobot penilaian tidak sama dengan 100%! Silakan perbaiki di
        <a href="{{route('weights.index')}}">Bobot Nilai</a>.
    </div>
@endif

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0">📊 Gradebook</h5>
            <small class="text-muted">
                Nilai dinormalkan ke skala 0–100 × bobot. KKM ditampilkan per sekolah.
            </small>
        </div>
        @if(count($rows) > 0)
        <div class="d-flex gap-2 flex-wrap justify-content-end">
            <span class="badge bg-success">A ≥ 90</span>
            <span class="badge bg-primary">B ≥ 80</span>
            <span class="badge bg-warning text-dark">C ≥ 70</span>
            <span class="badge bg-danger">D &lt; 70</span>
        </div>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    @foreach($displayWeights as $type => $w)
                        <th class="text-center">
                            {{$type}}<br>
                            <small class="text-muted">{{$w}}%</small>
                        </th>
                    @endforeach
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                @php
                    $badgeColor = match($r['predikat']) {
                        'A' => 'success',
                        'B' => 'primary',
                        'C' => 'warning',
                        default => 'danger',
                    };
                    $textColor = $r['predikat'] === 'C' ? 'text-dark' : '';
                @endphp
                <tr class="{{ $r['is_remedial'] ? 'table-danger' : '' }}">
                    <td>
                        <strong>{{$r['student']->name}}</strong>
                    </td>
                    <td>
                        <span class="badge bg-dark">{{$r['student']->class_name}}</span>
                    </td>
                    @foreach($displayWeights as $type => $w)
                        <td class="text-center">
                            @if(isset($r['averages'][$type]))
                                {{number_format($r['averages'][$type], 1)}}
                            @else
                                <span class="text-muted">–</span>
                            @endif
                        </td>
                    @endforeach
                    <td class="text-center">
                        <strong class="fs-6">{{number_format($r['final'], 2)}}</strong>
                        @if($r['weight_coverage'] < 100)
                            <br><small class="text-muted">({{$r['weight_coverage']}}% cakupan)</small>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge bg-{{$badgeColor}} {{$textColor}} fs-6 px-3">
                            {{$r['predikat']}}
                        </span>
                    </td>
                    <td class="text-center text-muted small">{{number_format($r['kkm'], 0)}}</td>
                    <td class="text-center">
                        @if($r['is_remedial'])
                            <span class="badge bg-danger">⚠ Remedial</span>
                        @else
                            <span class="badge bg-success">✓ Tuntas</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{count($displayWeights) + 6}}" class="text-center text-muted py-5">
                        Tidak ada data siswa untuk filter yang dipilih.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(count($rows) > 0)
    @php
        $totalFinal    = collect($rows)->sum('final');
        $countRows     = count($rows);
        $classAvg      = $countRows > 0 ? $totalFinal / $countRows : 0;
        $remedialCount = collect($rows)->where('is_remedial', true)->count();
        $tuntasCount   = $countRows - $remedialCount;
    @endphp
    <div class="row g-3 mt-2 text-center">
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa</small>
                <span class="fs-5 fw-bold">{{$countRows}}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Kelas</small>
                <span class="fs-5 fw-bold text-primary">{{number_format($classAvg, 2)}}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-success bg-opacity-10">
                <small class="text-muted d-block">Tuntas</small>
                <span class="fs-5 fw-bold text-success">{{$tuntasCount}}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-danger bg-opacity-10">
                <small class="text-muted d-block">Perlu Remedial</small>
                <span class="fs-5 fw-bold text-danger">{{$remedialCount}}</span>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
