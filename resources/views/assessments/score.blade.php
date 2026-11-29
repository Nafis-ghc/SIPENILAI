@extends('layouts.app') @section('content')
<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-1 fw-bold">{{$assessment->title}} — {{$assessment->subject->name}}</h5>
            <p class="text-muted mb-0">
                Kelas <strong>{{$assessment->class_name}}</strong> · 
                Jenis: <span class="badge bg-secondary">{{$assessment->type}}</span> · 
                Kategori: <span class="badge bg-info text-dark">{{$assessment->category}}</span> · 
                Maksimal: <strong>{{$assessment->max_score}}</strong> ·
                Guru Pengampu: <strong>{{$assessment->teacher?->name ?? '-'}}</strong>
            </p>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        <div class="d-flex gap-2">
            <a href="{{route('assessments.index')}}" class="btn btn-outline-secondary btn-sm">⬅️ Kembali ke Daftar</a>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
    <hr>
    <!-- Statistik Penilaian -->
    <div class="row g-3 text-center">
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa Kelas</small>
                <span class="fs-5 fw-bold">{{$totalStudents}} Siswa</span>
                @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Status Pengisian</small>
                <span class="fs-5 fw-bold @if($gradedCount == $totalStudents && $totalStudents > 0) text-success @else text-warning @endif">
                    {{$gradedCount}} / {{$totalStudents}} Dinilai
                </span>
                @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Nilai Kelas</small>
                <span class="fs-5 fw-bold text-primary">{{$avgScore > 0 ? $avgScore : '-'}}</span>
                @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
    @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Input Nilai Siswa</h6>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="isiSemuaNilai()">⚡ Isi Cepat Nilai Sama</button>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="kosongkanSemua()">🗑️ Kosongkan Semua</button>
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>

    @if($students->isEmpty())
        <div class="alert alert-warning">
            Tidak ditemukan data siswa untuk kelas <strong>{{$assessment->class_name}}</strong> di sekolah ini. 
            Pastikan nama kelas di data siswa sesuai dengan nama kelas pada penilaian ini.
            @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
    @else
        <form method="post" action="{{route('assessments.scores', $assessment)}}" id="scoreForm">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th style="width: 140px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width: 180px;">Nilai (0 - {{$assessment->max_score}})</th>
                            <th style="width: 140px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $s)
                        @php
                            $hasScore = isset($scores[$s->id]);
                            $val = $hasScore ? (float)$scores[$s->id] : '';
                        @endphp
                        <tr>
                            <td>{{$index + 1}}</td>
                            <td><code>{{$s->nis}}</code></td>
                            <td><strong>{{$s->name}}</strong></td>
                            <td>
                                <input type="number" 
                                       step="any" 
                                       min="0" 
                                       max="{{$assessment->max_score}}" 
                                       class="form-control score-input @if($hasScore) border-success @endif" 
                                       name="scores[{{$s->id}}]" 
                                       value="{{$val}}" 
                                       placeholder="Kosong"
                                       oninput="updateRowStatus(this)">
                            </td>
                            <td>
                                <span class="badge @if($hasScore) bg-success @else bg-secondary @endif status-badge">
                                    {{$hasScore ? 'Sudah Diisi' : 'Belum Diisi'}}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-muted">Tip: Kosongkan kotak nilai jika ingin menghapus nilai siswa yang bersangkutan.</small>
                <button type="submit" class="btn btn-success btn-lg px-4">
                    💾 Simpan Semua Nilai
                </button>
                @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>
        </form>
    @endif
    @if($assessment->isLocked())
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh {{$assessment->locker?->name}}
            pada {{$assessment->locked_at?->format('d/m/Y H:i')}}. Nilai tidak dapat diubah.
        </div>
    @elseif($assessment->isApproved())
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh {{$assessment->approver?->name}}.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    @elseif($assessment->isSubmitted())
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    @endif
</div>

<script>
function updateRowStatus(input) {
    const row = input.closest('tr');
    const badge = row.querySelector('.status-badge');
    if (input.value.trim() !== '') {
        badge.className = 'badge bg-success status-badge';
        badge.textContent = 'Akan Disimpan';
        input.classList.add('border-primary');
    } else {
        badge.className = 'badge bg-secondary status-badge';
        badge.textContent = 'Kosong';
        input.classList.remove('border-primary');
    }
}

function isiSemuaNilai() {
    const val = prompt('Masukkan nilai untuk semua siswa (0 - {{$assessment->max_score}}):', '80');
    if (val !== null && val.trim() !== '') {
        const num = parseFloat(val.replace(',', '.'));
        if (!isNaN(num) && num >= 0 && num <= {{$assessment->max_score}}) {
            document.querySelectorAll('.score-input').forEach(input => {
                input.value = num;
                updateRowStatus(input);
            });
        } else {
            alert('Nilai harus berupa angka antara 0 sampai {{$assessment->max_score}}');
        }
    }
}

function kosongkanSemua() {
    if (confirm('Kosongkan semua nilai pada form ini? (Nilai di database akan dihapus setelah Anda menekan Simpan)')) {
        document.querySelectorAll('.score-input').forEach(input => {
            input.value = '';
            updateRowStatus(input);
        });
    }
}
</script>
@endsection
