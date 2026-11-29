 <?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Daftar Penilaian</h5>
        <small class="text-muted">
            <?php if(auth()->user()->role === 'guru'): ?>
                Menampilkan penilaian yang Anda ampu (<?php echo e(auth()->user()->name); ?>)
            <?php elseif(auth()->user()->role === 'kepala'): ?>
                Pengawasan penilaian seluruh guru di <?php echo e(auth()->user()->school?->name ?? 'Sekolah'); ?>

            <?php else: ?>
                Pengawasan penilaian terpusat Yayasan Takhasus
            <?php endif; ?>
        </small>
    </div>
    <a href="<?php echo e(route('assessments.create')); ?>" class="btn btn-primary">+ Buat Penilaian</a>
</div>

<div class="card p-3 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Judul Penilaian</th>
                    <th>Mapel</th>
                    <?php if(in_array(auth()->user()->role, ['yayasan', 'kepala'])): ?>
                        <th>Guru Pengampu</th>
                    <?php endif; ?>
                    <th>Jenis & Kategori</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Status Pengisian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $countKey = $a->school_id . '|' . strtolower(trim($a->class_name));
                    $total = $classStudentCounts[$countKey] ?? 0;
                    $filled = $a->scores_count;
                    $isComplete = ($total > 0 && $filled >= $total);
                ?>
                <tr>
                    <td>
                        <strong class="d-block"><?php echo e($a->title); ?></strong>
                        <small class="text-muted"><?php echo e($a->date?->format('d/m/Y')); ?> · Maks: <?php echo e($a->max_score); ?></small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border"><?php echo e($a->subject->code); ?></span>
                        <small class="d-block"><?php echo e($a->subject->name); ?></small>
                    </td>
                    <?php if(in_array(auth()->user()->role, ['yayasan', 'kepala'])): ?>
                        <td>
                            <span class="fw-semibold"><?php echo e($a->teacher?->name ?? '-'); ?></span>
                        </td>
                    <?php endif; ?>
                    <td>
                        <span class="badge bg-secondary"><?php echo e($a->type); ?></span>
                        <span class="badge <?php if($a->category === 'Sumatif'): ?> bg-primary <?php else: ?> bg-info text-dark <?php endif; ?>"><?php echo e($a->category); ?></span>
                    </td>
                    <td>
                        <span class="badge bg-dark"><?php echo e($a->class_name); ?></span>
                    </td>
                    <td>
                        <span class="badge bg-<?php echo e($a->statusBadgeColor()); ?>"><?php echo e($a->statusLabel()); ?></span>
                        <?php if($a->submitted_at): ?>
                            <br><small class="text-muted">📤 <?php echo e($a->submitted_at->format('d/m H:i')); ?></small>
                        <?php endif; ?>
                        <?php if($a->approved_at): ?>
                            <br><small class="text-muted">✅ <?php echo e($a->approved_at->format('d/m H:i')); ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($isComplete): ?>
                            <span class="badge bg-success">✅ Lengkap (<?php echo e($filled); ?>/<?php echo e($total); ?>)</span>
                        <?php elseif($filled > 0): ?>
                            <span class="badge bg-warning text-dark">⚠️ Sebagian (<?php echo e($filled); ?>/<?php echo e($total); ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-danger">❌ Belum Diisi (0/<?php echo e($total); ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <?php if($a->isEditable()): ?>
                            <a href="<?php echo e(route('assessments.edit', $a)); ?>" class="btn btn-sm btn-primary">
                                ✏️ Isi Nilai
                            </a>
                            <?php else: ?>
                            <a href="<?php echo e(route('assessments.edit', $a)); ?>" class="btn btn-sm btn-outline-secondary">
                                👁 Lihat Nilai
                            </a>
                            <?php endif; ?>

                            
                            <?php if($a->isDraft() && (auth()->user()->role === 'guru' || in_array(auth()->user()->role, ['kepala','yayasan']))): ?>
                            <form method="post" action="<?php echo e(route('assessments.submit', $a)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-warning" title="Ajukan untuk persetujuan">📤</button>
                            </form>
                            <?php endif; ?>

                            <?php if($a->isSubmitted() && in_array(auth()->user()->role, ['kepala','yayasan'])): ?>
                            <form method="post" action="<?php echo e(route('assessments.approve', $a)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-success" title="Setujui">✅</button>
                            </form>
                            <?php endif; ?>

                            <?php if($a->isApproved() && in_array(auth()->user()->role, ['kepala','yayasan'])): ?>
                            <form method="post" action="<?php echo e(route('assessments.lock', $a)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-dark" title="Kunci">🔒</button>
                            </form>
                            <?php endif; ?>

                            <?php if(in_array($a->status, ['submitted','approved','locked']) && in_array(auth()->user()->role, ['kepala','yayasan'])): ?>
                            <form method="post" action="<?php echo e(route('assessments.reopen', $a)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-sm btn-outline-info" title="Buka kembali ke Draft"
                                        onclick="return confirm('Buka kembali penilaian ini ke Draft?')">🔓</button>
                            </form>
                            <?php endif; ?>

                            <?php if(!$a->isLocked()): ?>
                            <form class="d-inline" method="post" action="<?php echo e(route('assessments.destroy', $a)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus penilaian ini?')">🗑️</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data penilaian. Klik <strong>+ Buat Penilaian</strong> untuk memulai.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <?php echo e($assessments->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/assessments/index.blade.php ENDPATH**/ ?>