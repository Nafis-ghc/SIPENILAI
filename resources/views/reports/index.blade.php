@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">📄 Laporan & Rapor Siswa</h5>
        <small class="text-muted">
            @if($activeSemester)
                Periode Aktif: {{$activeSemester->academicYear?->name}} · Semester {{$activeSemester->name}}
            @endif
        </small>
    </div>
    <a class="btn btn-success" href="{{route('reports.csv')}}">⬇ Export CSV</a>
</div>

<div class="card p-3 mb-3">
    <form method="get" action="{{route('reports.index')}}" class="row g-2 align-items-end">
        @if(!auth()->user()->school_id)
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Jenjang / Sekolah</label>
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Sekolah</option>
                @foreach($schools as $sch)
                    <option value="{{$sch->id}}" @selected(request('school_id') == $sch->id)>{{$sch->name}} ({{$sch->level}})</option>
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
            <a href="{{route('reports.index')}}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Sekolah</th>
                    <th>Kelas</th>
                    <th>Status Rapor</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                @php $rc = $latestReports->get($s->id); @endphp
                <tr>
                    <td><code>{{$s->nis}}</code></td>
                    <td><strong>{{$s->name}}</strong></td>
                    <td>{{$s->school->name}}</td>
                    <td><span class="badge bg-dark">{{$s->class_name}}</span></td>
                    <td>
                        @if($rc)
                            <span class="badge bg-success">✅ Final v{{$rc->version}}</span>
                            <small class="text-muted d-block">{{$rc->finalized_at?->format('d/m/Y H:i')}}</small>
                        @else
                            <span class="badge bg-secondary">Draft (Live Preview)</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{route('reports.show', $s)}}" class="btn btn-sm btn-primary">
                            👁️ Preview / Cetak Rapor
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada data siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{$students->links()}}
    </div>
</div>
@endsection
