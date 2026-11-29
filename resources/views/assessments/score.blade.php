@extends('layouts.app')
@section('content')
@php
    $isLocked = $assessment->isLocked();
    $statusLabels = \App\Models\Score::STATUS_LABELS;
    $statusBadges = \App\Models\Score::STATUS_BADGES;
@endphp

<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-1 fw-bold">{{$assessment->title}} — {{$assessment->subject->name}}</h5>
            <p class="text-muted mb-0">
                Unit: <strong>{{$assessment->school?->level ?? '-'}}</strong> ·
                Kelas <strong>{{$assessment->class_name}}</strong> ·
                Jenis: <span class="badge bg-secondary">{{$assessment->type}}</span> ·
                Kategori: <span class="badge bg-info text-dark">{{$assessment->category}}</span> ·
                Maksimal: <strong>{{$assessment->max_score}}</strong> ·
                Guru Pengampu: <strong>{{$assessment->teacher?->name ?? '-'}}</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{route('assessments.index')}}" class="btn btn-outline-secondary btn-sm">⬅️ Kembali ke Daftar</a>
        </div>
    </div>

    @if($assessment->isLocked())
        <div class="alert alert-dark mt-3 mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mt-3 mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mt-3 mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif

    <hr>

    <!-- Statistik Penilaian -->
    <div class="row g-3 text-center">
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa Rombel</small>
                <span class="fs-5 fw-bold">{{$totalStudents}} Siswa</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Sudah Dinilai</small>
                <span class="fs-5 fw-bold @if($gradedCount == $totalStudents && $totalStudents > 0) text-success @else text-primary @endif">
                    {{$gradedCount}} / {{$totalStudents}}
                </span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Belum Dinilai / Status Khusus</small>
                <span class="fs-5 fw-bold text-secondary">{{$notGradedCount ?? ($totalStudents - $gradedCount)}} Siswa</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Nilai</small>
                <span class="fs-5 fw-bold text-info">{{$avgScore !== null ? $avgScore : '-'}}</span>
            </div>
        </div>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h6 class="mb-0 fw-bold">Daftar Input Nilai Siswa</h6>
            <small class="text-muted">Seluruh siswa terdaftar pada rombel otomatis dimuat. Siswa belum dinilai tidak otomatis dianggap 0.</small>
        </div>
        @if(!$isLocked && $students->isNotEmpty())
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="isiSemuaNilai()">⚡ Isi Semua Nilai</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="kosongkanSemua()">🧹 Kosongkan Semua</button>
            </div>
        @endif
    </div>

    @if($students->isEmpty())
        <div class="alert alert-warning mb-0">
            Tidak ditemukan data siswa terdaftar untuk rombel/kelas <strong>{{$assessment->class_name}}</strong> di unit ini.
            Pastikan siswa sudah memiliki enrollment aktif atau kelas yang sesuai.
        </div>
    @else
        <form method="post" action="{{route('assessments.scores', $assessment)}}" id="scoreForm">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th style="width: 120px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width: 170px;">Nilai (0 - {{$assessment->max_score}})</th>
                            <th style="width: 200px;">Status</th>
                            <th style="width: 220px;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $s)
                        @php
                            $rawScore = $s->score_value ?? ($scores[$s->id] ?? null);
                            $currentStatus = $s->score_status ?? ($rawScore !== null ? 'graded' : 'not_graded');
                            $val = ($currentStatus === 'graded' && $rawScore !== null) ? (float) $rawScore : '';
                            $isNonNumeric = in_array($currentStatus, ['absent', 'excused', 'makeup_required', 'not_applicable'], true);
                        @endphp
                        <tr>
                            <td>{{$index + 1}}</td>
                            <td><code>{{$s->nis}}</code></td>
                            <td>
                                <strong>{{$s->name}}</strong>
                                <span class="badge bg-{{$statusBadges[$currentStatus] ?? 'secondary'}} ms-1 row-badge" style="font-size: 0.7rem;">
                                    {{$statusLabels[$currentStatus] ?? 'Belum Dinilai'}}
                                </span>
                            </td>
                            <td>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       max="{{$assessment->max_score}}"
                                       class="form-control score-input @if($currentStatus === 'graded' && $val !== '') border-success @endif"
                                       name="scores[{{$s->id}}]"
                                       value="{{$val}}"
                                       placeholder="Belum dinilai"
                                       @disabled($isLocked || $isNonNumeric)
                                       oninput="onScoreInput(this)">
                            </td>
                            <td>
                                <select name="statuses[{{$s->id}}]"
                                        class="form-select status-select"
                                        @disabled($isLocked)
                                        onchange="onStatusChange(this)">
                                    @foreach($statusLabels as $stKey => $stLabel)
                                        <option value="{{$stKey}}" @selected($currentStatus === $stKey)>{{$stLabel}}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text"
                                       name="notes[{{$s->id}}]"
                                       class="form-control form-control-sm"
                                       value="{{$s->score_note ?? ''}}"
                                       placeholder="Opsional..."
                                       @disabled($isLocked)>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(!$isLocked)
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-muted">Tip: Kosongkan nilai & pilih "Belum Dinilai" jika belum ada nilai; pilih status khusus bila siswa tidak hadir/izin/susulan.</small>
                <button type="submit" class="btn btn-success btn-lg px-4">
                    💾 Simpan Semua Nilai
                </button>
            </div>
            @endif
        </form>
    @endif
</div>

<script>
const statusBadgeMap = @json($statusBadges);
const statusLabelMap = @json($statusLabels);
const nonNumericStatuses = ['absent', 'excused', 'makeup_required', 'not_applicable'];

function updateRowBadge(row, status) {
    const badge = row.querySelector('.row-badge');
    if (!badge) return;
    const badgeCls = statusBadgeMap[status] || 'secondary';
    badge.className = 'badge bg-' + badgeCls + ' ms-1 row-badge';
    badge.style.fontSize = '0.7rem';
    badge.textContent = statusLabelMap[status] || status;
}

function onScoreInput(input) {
    const row = input.closest('tr');
    const select = row.querySelector('.status-select');
    if (input.value.trim() !== '') {
        select.value = 'graded';
        input.classList.add('border-primary');
        updateRowBadge(row, 'graded');
    } else {
        if (select.value === 'graded') {
            select.value = 'not_graded';
        }
        input.classList.remove('border-primary');
        updateRowBadge(row, select.value);
    }
}

function onStatusChange(select) {
    const row = select.closest('tr');
    const input = row.querySelector('.score-input');
    const st = select.value;

    if (nonNumericStatuses.includes(st)) {
        input.value = '';
        input.disabled = true;
        input.classList.remove('border-primary', 'border-success');
    } else {
        input.disabled = false;
        if (st === 'not_graded') {
            input.value = '';
            input.classList.remove('border-primary', 'border-success');
        }
    }
    updateRowBadge(row, st);
}

function isiSemuaNilai() {
    const val = prompt('Masukkan nilai untuk semua siswa (0 - {{$assessment->max_score}}):', '80');
    if (val !== null && val.trim() !== '') {
        const num = parseFloat(val.replace(',', '.'));
        if (!isNaN(num) && num >= 0 && num <= {{$assessment->max_score}}) {
            document.querySelectorAll('.score-input').forEach(input => {
                input.disabled = false;
                input.value = num;
                onScoreInput(input);
            });
        } else {
            alert('Nilai harus berupa angka antara 0 sampai {{$assessment->max_score}}');
        }
    }
}

function kosongkanSemua() {
    if (confirm('Kosongkan semua nilai pada form ini? (Perubahan berlaku setelah Anda menekan Simpan)')) {
        document.querySelectorAll('.score-input').forEach(input => {
            const row = input.closest('tr');
            const select = row.querySelector('.status-select');
            input.disabled = false;
            input.value = '';
            select.value = 'not_graded';
            onScoreInput(input);
        });
    }
}
</script>
@endsection
