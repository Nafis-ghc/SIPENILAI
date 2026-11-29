<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">🔍 Audit Kelengkapan & Konsistensi Data</h4>
        <small class="text-muted">Pemeriksaan otomatis (deterministik) terhadap roster siswa, kelengkapan nilai, anomali skor, dan bobot penilaian · Diperiksa: <?php echo e($summary['checked_at']); ?></small>
    </div>
    <a href="<?php echo e(route('audit.index')); ?>" class="btn btn-outline-primary btn-sm">🔄 Jalankan Ulang Pemeriksaan</a>
</div>

<div class="row g-3 mb-4 text-center">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <small class="text-muted">Total Temuan</small>
            <div class="fs-2 fw-bold"><?php echo e($summary['total_findings']); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-danger">
            <small class="text-muted">Prioritas Tinggi</small>
            <div class="fs-2 fw-bold text-danger"><?php echo e($summary['high']); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <small class="text-muted">Prioritas Sedang</small>
            <div class="fs-2 fw-bold text-warning"><?php echo e($summary['medium']); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <small class="text-muted">Prioritas Rendah</small>
            <div class="fs-2 fw-bold text-info"><?php echo e($summary['low']); ?></div>
        </div>
    </div>
</div>

<div class="card p-4">
    <?php if(empty($findings)): ?>
        <div class="alert alert-success mb-0">
            ✅ Tidak ada anomali atau kekurangan data yang terdeteksi pada lingkup akses Anda.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 110px;">Prioritas</th>
                        <th style="width: 160px;">Kategori</th>
                        <th>Temuan & Penjelasan</th>
                        <th style="width: 150px;" class="text-end">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $findings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $sevBadge = match($f['severity']) {
                            'high'   => 'danger',
                            'medium' => 'warning text-dark',
                            default  => 'info text-dark',
                        };
                        $sevLabel = match($f['severity']) {
                            'high'   => 'Tinggi',
                            'medium' => 'Sedang',
                            default  => 'Rendah',
                        };
                    ?>
                    <tr>
                        <td><span class="badge bg-<?php echo e($sevBadge); ?>"><?php echo e($sevLabel); ?></span></td>
                        <td><span class="badge bg-secondary"><?php echo e($f['category']); ?></span></td>
                        <td>
                            <div class="fw-semibold"><?php echo e($f['title']); ?></div>
                            <small class="text-muted"><?php echo e($f['description']); ?></small>
                        </td>
                        <td class="text-end">
                            <?php if($f['action_url']): ?>
                                <a href="<?php echo e($f['action_url']); ?>" class="btn btn-sm btn-outline-primary"><?php echo e($f['action_label'] ?? 'Buka'); ?></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/audit/index.blade.php ENDPATH**/ ?>