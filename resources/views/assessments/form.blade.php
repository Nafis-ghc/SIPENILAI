@extends('layouts.app') @section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Buat Penilaian Baru</h5>
        <a href="{{route('assessments.index')}}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <form method="post" action="{{route('assessments.store')}}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <select class="form-select" name="subject_id" id="subjectSelect" required onchange="updateClassOptions()">
                    @foreach($subjects as $s)
                        <option value="{{$s->id}}" data-school-id="{{$s->school_id}}" @if(($selectedSubjectId ?? auth()->user()->subject_id) == $s->id) selected @endif>
                            @if($s->school)[{{$s->school->level}}] @endif{{$s->code}} - {{$s->name}}
                        </option>
                    @endforeach
                </select>
                @if(auth()->user()->role === 'guru' && auth()->user()->subject)
                    <small class="text-muted">Mata pelajaran yang Anda ampu: <strong>{{auth()->user()->subject->name}}</strong></small>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Penilaian</label>
                <input name="title" class="form-control" placeholder="Contoh: Ulangan Harian 1, PTS Semester 1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Penilaian</label>
                <select name="type" class="form-select" required>
                    @foreach(['Tugas','Kuis','Ulangan','PTS','PAS/SAS','Praktik','Proyek','Portofolio'] as $x)
                        <option value="{{$x}}">{{$x}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category" class="form-select" required>
                    <option value="Formatif">Formatif</option>
                    <option value="Sumatif">Sumatif</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="class_name" id="classSelect" class="form-select" required></select>
                <small class="text-muted">Pilih kelas siswa yang akan dinilai</small>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{date('Y-m-d')}}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nilai Maksimal</label>
                <input type="number" name="max_score" class="form-control" value="100" min="1" max="1000" required>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary px-4">💾 Simpan & Mulai Isi Nilai</button>
            <a href="{{route('assessments.index')}}" class="btn btn-outline-secondary ms-2">Batal</a>
        </div>
    </form>
</div>

<script>
const classesBySchool = @json($classesBySchool);
const preselectedClass = @json($selectedClassName ?? null);
function updateClassOptions() {
    const subjectSelect = document.getElementById('subjectSelect');
    const classSelect = document.getElementById('classSelect');
    const selectedOption = subjectSelect.options[subjectSelect.selectedIndex];
    const schoolId = selectedOption ? selectedOption.getAttribute('data-school-id') : null;
    const classes = (schoolId && classesBySchool[schoolId]) ? classesBySchool[schoolId] : [];

    classSelect.innerHTML = '';
    if (classes.length === 0) {
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = '-- Belum ada siswa di sekolah ini --';
        classSelect.appendChild(opt);
    } else {
        classes.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (preselectedClass && preselectedClass === c) opt.selected = true;
            classSelect.appendChild(opt);
        });
    }
}
document.addEventListener('DOMContentLoaded', updateClassOptions);
</script>
@endsection
