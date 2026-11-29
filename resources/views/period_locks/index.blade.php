@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">🔒 Kunci Periode & Audit Log</h5>
        <small class="text-muted">Finalisasi nilai semester dan rekam jejak perubahan</small>
    </div>
</div>

<div class="row g-4">

    {{-- ── Left: Lock Period Form + Active Locks ─────────────────────────── --}}
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Kunci Periode Semester</h6>
            <form method="post" action="{{route('period_locks.store')}}">
                @csrf
                @if(!auth()->user()->school_id)
                <div class="mb-3">
                    <label class="form-label">Sekolah</label>
                    <select name="school_id" class="form-select" required>
                        @foreach($schools as $sch)
                            <option value="{{$sch->id}}">{{$sch->name}} ({{$sch->level}})</option>
                        @endforeach
                    </select>
                </div>
                @else
                    <input type="hidden" name="school_id" value="{{auth()->user()->school_id}}">
                @endif
                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select name="semester_id" class="form-select" required>
                        @foreach($semesters as $sem)
                            <option value="{{$sem->id}}">
                                {{$sem->academicYear?->name}} — Semester {{$sem->name}}
                                @if($sem->is_active) (Aktif) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="Alasan penguncian..."></textarea>
                </div>
                <div class="alert alert-warning py-2 small">
                    ⚠️ Semua penilaian pada semester ini akan otomatis <strong>dikunci</strong> dan nilai tidak dapat diubah lagi.
                </div>
                <button class="btn btn-danger w-100">🔒 Kunci Periode</button>
            </form>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-3">Periode yang Dikunci</h6>
            @forelse($locks as $lock)
            <div class="d-flex justify-content-between align-items-start border rounded p-2 mb-2">
                <div>
                    <strong class="d-block">{{$lock->school->name}}</strong>
                    <small class="text-muted">
                        {{$lock->semester?->academicYear?->name}} — Semester {{$lock->semester?->name}}<br>
                        Dikunci oleh: {{$lock->locker?->name}}<br>
                        {{$lock->locked_at?->format('d/m/Y H:i')}}
                    </small>
                    @if($lock->note)
                        <small class="d-block text-secondary fst-italic">{{$lock->note}}</small>
                    @endif
                </div>
                <form method="post" action="{{route('period_locks.destroy', $lock)}}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-warning"
                            onclick="return confirm('Buka kunci periode ini?')">Buka</button>
                </form>
            </div>
            @empty
            <p class="text-muted small">Belum ada periode yang dikunci.</p>
            @endforelse
        </div>
    </div>

    {{-- ── Right: Audit Log ───────────────────────────────────────────────── --}}
    <div class="col-md-7">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">📋 Audit Log (50 Terakhir)</h6>
            <div class="table-responsive" style="max-height:600px; overflow-y:auto;">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAudit as $log)
                        @php
                            $badgeColor = match(true) {
                                str_contains($log->action, 'lock')    => 'dark',
                                str_contains($log->action, 'approv')  => 'primary',
                                str_contains($log->action, 'submit')  => 'warning',
                                str_contains($log->action, 'delete')  => 'danger',
                                str_contains($log->action, 'reopen')  => 'info',
                                default                               => 'secondary',
                            };
                        @endphp
                        <tr>
                            <td class="text-nowrap small">{{$log->created_at->format('d/m H:i')}}</td>
                            <td class="small">{{$log->user?->name ?? '—'}}</td>
                            <td>
                                <span class="badge bg-{{$badgeColor}}">{{$log->action}}</span>
                            </td>
                            <td class="small text-muted">
                                @if($log->old_values || $log->new_values)
                                    @if(isset($log->new_values['status']))
                                        → <strong>{{$log->new_values['status']}}</strong>
                                    @elseif(is_array($log->new_values))
                                        {{count($log->new_values)}} perubahan
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada log.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
