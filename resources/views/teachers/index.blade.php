@extends('layouts.app') @section('content')
@if(in_array(auth()->user()->role,['yayasan','kepala']))
<div class="card p-4 mb-4">
    <h5>Tambah Guru</h5>
    <form method="post" action="{{route('teachers.store')}}" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-3">
            <input class="form-control" name="name" placeholder="Nama guru" required>
        </div>
        <div class="col-md-3">
            <input class="form-control" name="username" placeholder="Username" required>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="school_id" required>
                @foreach(App\Models\School::all() as $s)
                    <option value="{{$s->id}}" @if(auth()->user()->school_id == $s->id) selected @endif>{{$s->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="subject_id">
                <option value="">-- Pilih Mapel Ampu (Opsional) --</option>
                @foreach($subjects as $sb)
                    <option value="{{$sb->id}}">{{$sb->code}} - {{$sb->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>
</div>
@endif
<div class="card p-3">
    <h5>Data Guru</h5>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Sekolah</th>
                <th>Mata Pelajaran Ampu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $t)
            <tr>
                <td><strong>{{$t->name}}</strong></td>
                <td><code>{{$t->username}}</code></td>
                <td>{{$t->school?->name ?? '-'}}</td>
                <td>
                    @if($t->subject)
                        <span class="badge bg-info text-dark">{{$t->subject->code}} - {{$t->subject->name}}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{$teachers->links()}}
</div>
@endsection
