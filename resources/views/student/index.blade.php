@extends('layouts.app') @section('content')
<div class="card p-4 mb-4">
    <h5>Nilai Saya: {{ $s->name}}</h5>
    <p class="mb-0">NIS {{$s->nis}} · Kelas {{$s->class_name}} · {{$s->school->name}}</p>
</div>
<div class="card p-4">
    <h5>Riwayat Nilai</h5>
    <table class="table">
        <thead>
            <tr>
                <th>Mapel</th>
                <th>Penilaian</th>
                <th>Jenis</th>
                <th>Nilai</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scores as $sc)
            <tr>
                <td>{{$sc->assessment->subject->name}}</td>
                <td>{{$sc->assessment->title}}</td>
                <td>{{$sc->assessment->type}}</td>
                <td><strong>{{(float)$sc->score}}</strong></td>
                <td>{{$sc->assessment->date?->format('d-m-Y')}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@if($attitude)
<div class="card p-4 mt-4">
    <h5>Sikap / Karakter</h5>
    <p>Disiplin: {{$attitude->discipline}} · Tanggung Jawab: {{$attitude->responsibility}} · Kejujuran: {{$attitude->honesty}} · Kerja Sama: {{$attitude->cooperation}}</p>
    <p class="mb-0">{{$attitude->note}}</p>
</div>
@endif
@endsection
