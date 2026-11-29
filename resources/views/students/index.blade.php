@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Data Siswa</h5>
    @if(in_array(auth()->user()->role, ['yayasan', 'kepala']))
        <a class="btn btn-primary" href="{{route('students.create')}}">+ Tambah Siswa</a>
    @endif
</div>

<div class="card p-3 mb-3">
    <form method="get" action="{{route('students.index')}}" class="row g-2 align-items-end">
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
            <a href="{{route('students.index')}}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Sekolah</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td>{{$s->nis}}</td>
                    <td>{{$s->name}}</td>
                    <td>{{$s->school->name}}</td>
                    <td><span class="badge bg-dark">{{$s->class_name}}</span></td>
                    <td>{{$s->gender}}</td>
                    <td>
                        @if(in_array(auth()->user()->role, ['yayasan', 'kepala']))
                            <a href="{{route('students.edit', $s)}}" class="btn btn-sm btn-warning">Edit</a>
                        @endif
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
