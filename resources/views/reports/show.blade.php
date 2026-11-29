@extends('layouts.app')
@section('content')

<style>
@media print {
    .sidebar, .no-print, .alert { display: none !important; }
    main { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 no-print">
    <div class="d-flex align-items-center gap-2">
        <a href="{{route('reports.index')}}" class="btn btn-outline-secondary btn-sm">⬅️ Kembali</a>
        @if($versions->count() > 0)
            <div class="btn-group btn-group-sm">
                <a href="{{route('reports.show', [$student, 'preview' => 1])}}"
                   class="btn {{ !$selectedReport ? 'btn-primary' : 'btn-outline-primary' }}">
                    Live Preview
                </a>
                @foreach($versions as $v)
                    <a href="{{route('reports.show', [$student, 'version' => $v->version])}}"
                       class="btn {{ ($selectedReport && $selectedReport->version === $v->version) ? 'btn-success' : 'btn-outline-success' }}">
                        Final v{{$v->version}}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    <button onclick="window.print()" class="btn btn-dark btn-sm">🖨️ Cetak / Simpan PDF</button>
</div>

<div class="card p-4 mb-4">
    {{-- Header Rapor --}}
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
            <h4 class="fw-bold mb-1">LAPORAN HASIL BELAJAR (RAPOR)</h4>
            <div class="text-muted">
                <strong>{{$data['school']['name'] ?? '-'}}</strong> ({{$data['school']['level'] ?? '-'}}) ·
                Tahun Ajaran {{$data['semester']['academic_year'] ?? '-'}} ·
                Semester {{$data['semester']['name'] ?? '-'}}
            </div>
        </div>
        <div class="text-end">
            @if($selectedReport)
                <span class="badge bg-success fs-6">FINAL v{{$selectedReport->version}}</span>
                <small class="d-block text-muted mt-1">
                    Disahkan: {{$selectedReport->finalizer?->name ?? '-'}}<br>
                    {{$selectedReport->finalized_at?->format('d/m/Y H:i')}}
                </small>
            @else
                <span class="badge bg-warning text-dark fs-6">DRAFT / LIVE PREVIEW</span>
            @endif
        </div>
    </div>

    {{-- Identitas Siswa --}}
    <div class="row g-2 mb-4 small">
        <div class="col-md-6">
            <div><strong>Nama Siswa:</strong> {{$data['student']['name'] ?? '-'}}</div>
            <div><strong>NIS / NISN:</strong> {{$data['student']['nis'] ?? '-'}} / {{$data['student']['nisn'] ?? '-'}}</div>
        </div>
        <div class="col-md-6">
            <div><strong>Kelas:</strong> {{$data['student']['class_name'] ?? '-'}}</div>
            <div><strong>KKM Sekolah:</strong> {{number_format($data['school']['default_kkm'] ?? 70, 0)}}</div>
        </div>
    </div>

    {{-- Tabel Nilai Mata Pelajaran --}}
    <h6 class="fw-bold mb-2">A. Capaian Akademik</h6>
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode</th>
                    <th>Mata Pelajaran</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                    <th class="text-center">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['subjects'] ?? [] as $idx => $subj)
                <tr>
                    <td>{{$idx + 1}}</td>
                    <td><code>{{$subj['code']}}</code></td>
                    <td>{{$subj['name']}}</td>
                    <td class="text-center">{{number_format($subj['kkm'], 0)}}</td>
                    <td class="text-center fw-bold">
                        {{$subj['has_scores'] ? number_format($subj['final'], 2) : '-'}}
                    </td>
                    <td class="text-center">
                        @if($subj['has_scores'])
                            <span class="badge bg-primary">{{$subj['predikat']}}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if(!$subj['has_scores'])
                            <span class="text-muted small">Belum ada nilai</span>
                        @elseif($subj['is_remedial'])
                            <span class="badge bg-danger">Belum Tuntas (Remedial)</span>
                        @else
                            <span class="badge bg-success">Tuntas</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end">Rata-rata Nilai Akhir</th>
                    <th class="text-center">{{number_format($data['overall_average'] ?? 0, 2)}}</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Sikap & Karakter --}}
    <h6 class="fw-bold mb-2">B. Sikap & Karakter</h6>
    @if(!empty($data['attitude']))
    <div class="row g-2 mb-4">
        <div class="col-md-3"><div class="border rounded p-2">Kedisiplinan: <strong>{{$data['attitude']['discipline']}}/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Tanggung Jawab: <strong>{{$data['attitude']['responsibility']}}/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Kejujuran: <strong>{{$data['attitude']['honesty']}}/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Kerja Sama: <strong>{{$data['attitude']['cooperation']}}/4</strong></div></div>
        @if(!empty($data['attitude']['note']))
            <div class="col-12"><small class="text-muted">Catatan Sikap: {{$data['attitude']['note']}}</small></div>
        @endif
    </div>
    @else
        <p class="text-muted small mb-4">Belum ada penilaian sikap pada semester ini.</p>
    @endif

    {{-- Catatan Wali Kelas --}}
    <h6 class="fw-bold mb-2">C. Catatan Wali Kelas</h6>
    <div class="border rounded p-3 bg-light mb-3">
        {{ $data['homeroom_note'] ?? ($selectedReport?->homeroom_note ?: 'Tetap semangat belajar dan tingkatkan prestasi.') }}
    </div>
</div>

{{-- Form Finalisasi untuk Kepala Sekolah / Yayasan --}}
@if(in_array(auth()->user()->role, ['kepala', 'yayasan']) && $activeSemester)
<div class="card p-4 no-print">
    <h6 class="fw-bold mb-2">✅ Finalisasi & Simpan Snapshot Rapor</h6>
    <p class="text-muted small mb-3">
        Menyimpan salinan permanen (snapshot) nilai rapor saat ini untuk
        <strong>{{$student->name}}</strong> (Semester {{$activeSemester->name}}).
        Perubahan nilai/bobot di masa depan tidak akan mengubah snapshot yang sudah difinalisasi.
    </p>
    <form method="post" action="{{route('reports.finalize', $student)}}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-semibold">Catatan Wali Kelas (Opsional)</label>
            <textarea name="homeroom_note" class="form-control" rows="2" placeholder="Contoh: Pertahankan prestasi dan keaktifan di kelas.">{{$selectedReport?->homeroom_note}}</textarea>
        </div>
        <button class="btn btn-success" onclick="return confirm('Finalisasi dan simpan snapshot rapor siswa ini?')">
            🔒 Finalisasi Rapor ({{ $versions->count() > 0 ? 'Buat Versi ' . ($versions->max('version') + 1) : 'Versi 1' }})
        </button>
    </form>
</div>
@endif

@endsection
