<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title ?? 'SIPENILAI' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: 100vh; background: #172554; }
        .sidebar a { color: #dbeafe; text-decoration: none; display: block; padding: 10px 14px; border-radius: 10px; margin: 3px 0; font-size: 0.95rem; }
        .sidebar a:hover { background: #1e3a8a; }
        .brand { font-weight: 800; color: white; }
        .card { border: 0; box-shadow: 0 4px 18px #0f172a12; }
        .table { vertical-align: middle; }
        .badge-role { text-transform: uppercase; font-size: 0.75rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <div class="brand fs-5 mb-4">
                📚 SIPENILAI<br>
                <small class="fw-normal">Yayasan Takhasus</small>
            </div>

            @if(in_array(auth()->user()->role, ['yayasan', 'kepala', 'guru']))
                <a href="{{route('dashboard')}}">🏠 Dashboard</a>
                <a href="{{route('students.index')}}">👨‍🎓 Data Siswa</a>
                <a href="{{route('teachers.index')}}">👩‍🏫 Data Guru</a>
                <a href="{{route('subjects.index')}}">📘 Mata Pelajaran</a>
                <a href="{{route('assessments.index')}}">📝 Penilaian</a>
                <a href="{{route('gradebook')}}">📊 Gradebook</a>
                <a href="{{route('attitudes.index')}}">⭐ Sikap/Karakter</a>
                <a href="{{route('weights.index')}}">⚖️ Bobot Nilai</a>
                <a href="{{route('period_locks.index')}}">🔒 Kunci Periode</a>
                <a href="{{route('reports.index')}}">📄 Laporan</a>
                <a href="{{route('audit.index')}}">🔍 Audit Data</a>
            @elseif(auth()->user()->role === 'siswa')
                <a href="{{route('student.portal')}}">🏠 Dashboard Siswa</a>
                <a href="{{route('student.portal')}}">📊 Nilai Saya</a>
            @elseif(auth()->user()->role === 'wali')
                <a href="{{route('parent.portal')}}">🏠 Dashboard Wali</a>
                <a href="{{route('parent.portal')}}">👨‍👩‍👧 Nilai Anak</a>
            @endif

            @if(auth()->user()->role === 'yayasan')
                <a href="{{route('monitoring')}}">🏫 Monitoring Yayasan</a>
            @endif

            <form action="{{route('logout')}}" method="post" class="mt-4">
                @csrf
                <button class="btn btn-outline-light w-100">Keluar</button>
            </form>
        </aside>

        <main class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">{{ $heading ?? 'SIPENILAI' }}</h4>
                    <small class="text-muted">
                        <strong>{{auth()->user()->name}}</strong> · 
                        <span class="badge bg-primary badge-role">{{auth()->user()->role}}</span>
                        @if(auth()->user()->subject)
                            · <span class="badge bg-info text-dark">{{auth()->user()->subject->name}}</span>
                        @endif
                        @if(auth()->user()->school)
                            · <span>{{auth()->user()->school->name}}</span>
                        @endif
                        @if(isset($activeSemester) && $activeSemester)
                            · <span class="badge bg-secondary">{{$activeSemester->academicYear?->name}} · Semester {{$activeSemester->name}}</span>
                        @endif
                    </small>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{session('success')}}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{$e}}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{$slot ?? ''}}
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
