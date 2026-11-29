@extends('layouts.app')
@section('content')
<div class="card p-4">
    <form method="post" action="{{$student->exists ? route('students.update', $student) : route('students.store')}}">
        @csrf
        @if($student->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input name="name" class="form-control" value="{{$student->name}}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">NIS</label>
                <input name="nis" class="form-control" value="{{$student->nis}}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">NISN</label>
                <input name="nisn" class="form-control" value="{{$student->nisn}}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Sekolah</label>
                <select name="school_id" id="schoolSelect" class="form-select" required onchange="updateStudentClassOptions()">
                    @foreach($schools as $s)
                        <option value="{{$s->id}}" data-level="{{$s->level}}" @selected($student->school_id == $s->id)>{{$s->name}} ({{$s->level}})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kelas</label>
                <select name="class_name" id="studentClassSelect" class="form-select" required></select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-select">
                    <option value="L">Laki-laki</option>
                    <option value="P" @selected($student->gender === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tempat Lahir</label>
                <input name="birth_place" class="form-control" value="{{$student->birth_place}}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="form-control" value="{{$student->birth_date?->format('Y-m-d')}}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nama Wali</label>
                <input name="parent_name" class="form-control" value="{{$student->parent_name}}">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control">{{$student->address}}</textarea>
            </div>
        </div>
        <button class="btn btn-primary mt-4">Simpan</button>
    </form>
</div>

<script>
const levelClasses = {
    SD: ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
    MTs: ['Kelas 7', 'Kelas 8', 'Kelas 9'],
    MA: ['Kelas 10', 'Kelas 11', 'Kelas 12'],
    SMP: ['Kelas 7', 'Kelas 8', 'Kelas 9'],
    SMA: ['Kelas 10', 'Kelas 11', 'Kelas 12'],
    SMK: ['Kelas 10', 'Kelas 11', 'Kelas 12']
};
const currentClass = @json($student->class_name);

function updateStudentClassOptions() {
    const schoolSelect = document.getElementById('schoolSelect');
    const classSelect = document.getElementById('studentClassSelect');
    const level = schoolSelect.options[schoolSelect.selectedIndex]?.getAttribute('data-level') || 'MA';
    const options = levelClasses[level] || levelClasses.MA;

    classSelect.innerHTML = '';
    options.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c;
        opt.textContent = c;
        if (currentClass === c) opt.selected = true;
        classSelect.appendChild(opt);
    });
}
document.addEventListener('DOMContentLoaded', updateStudentClassOptions);
</script>
@endsection
