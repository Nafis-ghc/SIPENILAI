@extends('layouts.app') @section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Daftar Penilaian</h5>
        <small class="text-muted">
            @if(auth()->user()->role === 'guru')
                Menampilkan penilaian yang Anda ampu ({{auth()->user()->name}})
            @elseif(auth()->user()->role === 'kepala')
                Pengawasan penilaian seluruh guru di {{auth()->user()->school?->name ?? 'Sekolah'}}
            @else
                Pengawasan penilaian terpusat Yayasan Takhasus
            @endif
        </small>
    </div>
    <a href="{{route('assessments.create')}}" class="btn btn-primary">+ Buat Penilaian</a>
</div>

<div class="card p-3 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Judul Penilaian</th>
                    <th>Mapel</th>
                    @if(in_array(auth()->user()->role, ['yayasan', 'kepala']))
                        <th>Guru Pengampu</th>
                    @endif
                    <th>Jenis & Kategori</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Status Pengisian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assessments as $a)
                @php
                    $countKey = $a->school_id . '|' . strtolower(trim($a->class_name));
                    $total = $classStudentCounts[$countKey] ?? 0;
                    $filled = $a->scores_count;
                    $isComplete = ($total > 0 && $filled >= $total);
                @endphp
                <tr>
                    <td>
                        <strong class="d-block">{{$a->title}}</strong>
                        <small class="text-muted">{{$a->date?->format('d/m/Y')}} · Maks: {{$a->max_score}}</small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{$a->subject->code}}</span>
                        <small class="d-block">{{$a->subject->name}}</small>
                    </td>
                    @if(in_array(auth()->user()->role, ['yayasan', 'kepala']))
                        <td>
                            <span class="fw-semibold">{{$a->teacher?->name ?? '-'}}</span>
                        </td>
                    @endif
                    <td>
                        <span class="badge bg-secondary">{{$a->type}}</span>
                        <span class="badge @if($a->category === 'Sumatif') bg-primary @else bg-info text-dark @endif">{{$a->category}}</span>
                    </td>
                    <td>
                        <span class="badge bg-dark">{{$a->class_name}}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{$a->statusBadgeColor()}}">{{$a->statusLabel()}}</span>
                        @if($a->submitted_at)
                            <br><small class="text-muted">📤 {{$a->submitted_at->format('d/m H:i')}}</small>
                        @endif
                        @if($a->approved_at)
                            <br><small class="text-muted">✅ {{$a->approved_at->format('d/m H:i')}}</small>
                        @endif
                    </td>
                    <td>
                        @if($isComplete)
                            <span class="badge bg-success">✅ Lengkap ({{$filled}}/{{$total}})</span>
                        @elseif($filled > 0)
                            <span class="badge bg-warning text-dark">⚠️ Sebagian ({{$filled}}/{{$total}})</span>
                        @else
                            <span class="badge bg-danger">❌ Belum Diisi (0/{{$total}})</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group">
                            @if($a->isEditable())
                            <a href="{{route('assessments.edit', $a)}}" class="btn btn-sm btn-primary">
                                ✏️ Isi Nilai
                            </a>
                            @else
                            <a href="{{route('assessments.edit', $a)}}" class="btn btn-sm btn-outline-secondary">
                                👁 Lihat Nilai
                            </a>
                            @endif

                            {{-- Workflow buttons --}}
                            @if($a->isDraft() && (auth()->user()->role === 'guru' || in_array(auth()->user()->role, ['kepala','yayasan'])))
                            <form method="post" action="{{route('assessments.submit', $a)}}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-warning" title="Ajukan untuk persetujuan">📤</button>
                            </form>
                            @endif

                            @if($a->isSubmitted() && in_array(auth()->user()->role, ['kepala','yayasan']))
                            <form method="post" action="{{route('assessments.approve', $a)}}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" title="Setujui">✅</button>
                            </form>
                            @endif

                            @if($a->isApproved() && in_array(auth()->user()->role, ['kepala','yayasan']))
                            <form method="post" action="{{route('assessments.lock', $a)}}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-dark" title="Kunci">🔒</button>
                            </form>
                            @endif

                            @if(in_array($a->status, ['submitted','approved','locked']) && in_array(auth()->user()->role, ['kepala','yayasan']))
                            <form method="post" action="{{route('assessments.reopen', $a)}}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-info" title="Buka kembali ke Draft"
                                        onclick="return confirm('Buka kembali penilaian ini ke Draft?')">🔓</button>
                            </form>
                            @endif

                            @if(!$a->isLocked())
                            <form class="d-inline" method="post" action="{{route('assessments.destroy', $a)}}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus penilaian ini?')">🗑️</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data penilaian. Klik <strong>+ Buat Penilaian</strong> untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{$assessments->links()}}
    </div>
</div>
@endsection
