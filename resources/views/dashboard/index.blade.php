@extends('layouts.app')
@section('content')

<div class="row g-3 mb-4">
    @foreach([
        ['🏫', 'Unit Sekolah', 'schools', 'primary'],
        ['👨‍🎓', 'Siswa', 'students', 'success'],
        ['👩‍🏫', 'Guru', 'teachers', 'info'],
        ['📝', 'Penilaian', 'assessments', 'warning'],
        ['📄', 'Rapor Final', 'reports', 'dark'],
    ] as [$icon, $label, $key, $color])
    <div class="col-md">
        <div class="card p-3 h-100 border-start border-4 border-{{$color}}">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">{{$label}}</div>
                    <div class="fs-2 fw-bold">{{$stats[$key] ?? 0}}</div>
                </div>
                <div class="fs-2">{{$icon}}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($u->role === 'guru')
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0">📚 Penugasan Mengajar Aktif</h6>
            <small class="text-muted">
                Kelas dan mata pelajaran berdasarkan penugasan resmi Anda
                @if($activeSemester)
                    ({{$activeSemester->academicYear?->name}} · Semester {{$activeSemester->name}})
                @endif
            </small>
        </div>
        <a href="{{route('assessments.create')}}" class="btn btn-sm btn-primary">+ Buat Penilaian Baru</a>
    </div>

    @if($assignments->isEmpty())
        <div class="alert alert-warning mb-0">
            Belum ada penugasan mengajar aktif pada periode ini. Hubungi Kepala Sekolah / Admin Unit untuk pemetaan rombel dan mata pelajaran.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Unit</th>
                        <th>Rombel</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Siswa Terdaftar</th>
                        <th class="text-center">Penilaian</th>
                        <th class="text-end">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments as $asg)
                    <tr>
                        <td>
                            <span class="badge bg-primary">{{$asg->school?->level ?? '-'}}</span>
                            <span class="text-muted small ms-1">{{$asg->school?->name}}</span>
                        </td>
                        <td>
                            <strong>{{$asg->classGroup?->name ?? '-'}}</strong>
                            @if($asg->classGroup?->gradeLevel)
                                <small class="text-muted d-block">{{$asg->classGroup->gradeLevel->code}}</small>
                            @endif
                        </td>
                        <td>
                            <strong>{{$asg->subject?->name ?? '-'}}</strong>
                            <small class="text-muted d-block">{{$asg->subject?->code}}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                {{$asg->student_count}} Siswa
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{$asg->assessment_count}}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{route('assessments.create', ['subject_id' => $asg->subject_id, 'class_name' => $asg->classGroup?->name])}}"
                               class="btn btn-sm btn-primary">+ Nilai</a>
                            <a href="{{route('gradebook', ['class_name' => $asg->classGroup?->name])}}"
                               class="btn btn-sm btn-outline-primary">Gradebook</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endif

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">📊 Status Workflow Penilaian</h6>
            <div class="row g-2 text-center">
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">Draft</small>
                        <span class="fs-4 fw-bold text-secondary">{{$workflowCounts['draft']}}</span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-warning bg-opacity-10">
                        <small class="text-muted d-block">Diajukan</small>
                        <span class="fs-4 fw-bold text-warning">{{$workflowCounts['submitted']}}</span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-primary bg-opacity-10">
                        <small class="text-muted d-block">Disetujui</small>
                        <span class="fs-4 fw-bold text-primary">{{$workflowCounts['approved']}}</span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-dark bg-opacity-10">
                        <small class="text-muted d-block">Dikunci</small>
                        <span class="fs-4 fw-bold text-dark">{{$workflowCounts['locked']}}</span>
                    </div>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2 flex-wrap">
                <a href="{{route('assessments.index')}}" class="btn btn-sm btn-primary">Kelola Penilaian</a>
                <a href="{{route('gradebook')}}" class="btn btn-sm btn-outline-primary">Buka Gradebook</a>
                <a href="{{route('reports.index')}}" class="btn btn-sm btn-outline-success">Lihat Rapor</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">📋 Aktivitas Audit Terbaru</h6>
            @forelse($recentLogs as $log)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <span class="badge bg-secondary">{{$log->action}}</span>
                        <span class="ms-1">{{$log->user?->name ?? 'System'}}</span>
                    </div>
                    <span class="text-muted">{{$log->created_at->format('d/m H:i')}}</span>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
