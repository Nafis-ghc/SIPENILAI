@extends('layouts.app')
@section('content')

<div class="row g-3 mb-4">
    @foreach([
        ['🏫', 'Sekolah', 'schools', 'primary'],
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
