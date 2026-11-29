<?php $__env->startSection('content'); ?>

<style>
@media print {
    .sidebar, .no-print, .alert { display: none !important; }
    main { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2 no-print">
    <div class="d-flex align-items-center gap-2">
        <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-outline-secondary btn-sm">⬅️ Kembali</a>
        <?php if($versions->count() > 0): ?>
            <div class="btn-group btn-group-sm">
                <a href="<?php echo e(route('reports.show', [$student, 'preview' => 1])); ?>"
                   class="btn <?php echo e(!$selectedReport ? 'btn-primary' : 'btn-outline-primary'); ?>">
                    Live Preview
                </a>
                <?php $__currentLoopData = $versions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('reports.show', [$student, 'version' => $v->version])); ?>"
                       class="btn <?php echo e(($selectedReport && $selectedReport->version === $v->version) ? 'btn-success' : 'btn-outline-success'); ?>">
                        Final v<?php echo e($v->version); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
    <button onclick="window.print()" class="btn btn-dark btn-sm">🖨️ Cetak / Simpan PDF</button>
</div>

<div class="card p-4 mb-4">
    
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
        <div>
            <h4 class="fw-bold mb-1">LAPORAN HASIL BELAJAR (RAPOR)</h4>
            <div class="text-muted">
                <strong><?php echo e($data['school']['name'] ?? '-'); ?></strong> (<?php echo e($data['school']['level'] ?? '-'); ?>) ·
                Tahun Ajaran <?php echo e($data['semester']['academic_year'] ?? '-'); ?> ·
                Semester <?php echo e($data['semester']['name'] ?? '-'); ?>

            </div>
        </div>
        <div class="text-end">
            <?php if($selectedReport): ?>
                <span class="badge bg-success fs-6">FINAL v<?php echo e($selectedReport->version); ?></span>
                <small class="d-block text-muted mt-1">
                    Disahkan: <?php echo e($selectedReport->finalizer?->name ?? '-'); ?><br>
                    <?php echo e($selectedReport->finalized_at?->format('d/m/Y H:i')); ?>

                </small>
            <?php else: ?>
                <span class="badge bg-warning text-dark fs-6">DRAFT / LIVE PREVIEW</span>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="row g-2 mb-4 small">
        <div class="col-md-6">
            <div><strong>Nama Siswa:</strong> <?php echo e($data['student']['name'] ?? '-'); ?></div>
            <div><strong>NIS / NISN:</strong> <?php echo e($data['student']['nis'] ?? '-'); ?> / <?php echo e($data['student']['nisn'] ?? '-'); ?></div>
        </div>
        <div class="col-md-6">
            <div><strong>Kelas:</strong> <?php echo e($data['student']['class_name'] ?? '-'); ?></div>
            <div><strong>KKM Sekolah:</strong> <?php echo e(number_format($data['school']['default_kkm'] ?? 70, 0)); ?></div>
        </div>
    </div>

    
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
                <?php $__currentLoopData = $data['subjects'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $subj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($idx + 1); ?></td>
                    <td><code><?php echo e($subj['code']); ?></code></td>
                    <td><?php echo e($subj['name']); ?></td>
                    <td class="text-center"><?php echo e(number_format($subj['kkm'], 0)); ?></td>
                    <td class="text-center fw-bold">
                        <?php echo e($subj['has_scores'] ? number_format($subj['final'], 2) : '-'); ?>

                    </td>
                    <td class="text-center">
                        <?php if($subj['has_scores']): ?>
                            <span class="badge bg-primary"><?php echo e($subj['predikat']); ?></span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if(!$subj['has_scores']): ?>
                            <span class="text-muted small">Belum ada nilai</span>
                        <?php elseif($subj['is_remedial']): ?>
                            <span class="badge bg-danger">Belum Tuntas (Remedial)</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tuntas</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="4" class="text-end">Rata-rata Nilai Akhir</th>
                    <th class="text-center"><?php echo e(number_format($data['overall_average'] ?? 0, 2)); ?></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>

    
    <h6 class="fw-bold mb-2">B. Sikap & Karakter</h6>
    <?php if(!empty($data['attitude'])): ?>
    <div class="row g-2 mb-4">
        <div class="col-md-3"><div class="border rounded p-2">Kedisiplinan: <strong><?php echo e($data['attitude']['discipline']); ?>/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Tanggung Jawab: <strong><?php echo e($data['attitude']['responsibility']); ?>/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Kejujuran: <strong><?php echo e($data['attitude']['honesty']); ?>/4</strong></div></div>
        <div class="col-md-3"><div class="border rounded p-2">Kerja Sama: <strong><?php echo e($data['attitude']['cooperation']); ?>/4</strong></div></div>
        <?php if(!empty($data['attitude']['note'])): ?>
            <div class="col-12"><small class="text-muted">Catatan Sikap: <?php echo e($data['attitude']['note']); ?></small></div>
        <?php endif; ?>
    </div>
    <?php else: ?>
        <p class="text-muted small mb-4">Belum ada penilaian sikap pada semester ini.</p>
    <?php endif; ?>

    
    <h6 class="fw-bold mb-2">C. Catatan Wali Kelas</h6>
    <div class="border rounded p-3 bg-light mb-3">
        <?php echo e($data['homeroom_note'] ?? ($selectedReport?->homeroom_note ?: 'Tetap semangat belajar dan tingkatkan prestasi.')); ?>

    </div>
</div>


<?php if(in_array(auth()->user()->role, ['kepala', 'yayasan']) && $activeSemester): ?>
<div class="card p-4 no-print">
    <h6 class="fw-bold mb-2">✅ Finalisasi & Simpan Snapshot Rapor</h6>
    <p class="text-muted small mb-3">
        Menyimpan salinan permanen (snapshot) nilai rapor saat ini untuk
        <strong><?php echo e($student->name); ?></strong> (Semester <?php echo e($activeSemester->name); ?>).
        Perubahan nilai/bobot di masa depan tidak akan mengubah snapshot yang sudah difinalisasi.
    </p>
    <form method="post" action="<?php echo e(route('reports.finalize', $student)); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Catatan Wali Kelas (Opsional)</label>
            <textarea name="homeroom_note" class="form-control" rows="2" placeholder="Contoh: Pertahankan prestasi dan keaktifan di kelas."><?php echo e($selectedReport?->homeroom_note); ?></textarea>
        </div>
        <button class="btn btn-success" onclick="return confirm('Finalisasi dan simpan snapshot rapor siswa ini?')">
            🔒 Finalisasi Rapor (<?php echo e($versions->count() > 0 ? 'Buat Versi ' . ($versions->max('version') + 1) : 'Versi 1'); ?>)
        </button>
    </form>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/reports/show.blade.php ENDPATH**/ ?>