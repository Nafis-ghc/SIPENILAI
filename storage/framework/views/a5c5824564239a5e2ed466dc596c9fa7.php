<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">🔒 Kunci Periode & Audit Log</h5>
        <small class="text-muted">Finalisasi nilai semester dan rekam jejak perubahan</small>
    </div>
</div>

<div class="row g-4">

    
    <div class="col-md-5">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Kunci Periode Semester</h6>
            <form method="post" action="<?php echo e(route('period_locks.store')); ?>">
                <?php echo csrf_field(); ?>
                <?php if(!auth()->user()->school_id): ?>
                <div class="mb-3">
                    <label class="form-label">Sekolah</label>
                    <select name="school_id" class="form-select" required>
                        <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sch->id); ?>"><?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php else: ?>
                    <input type="hidden" name="school_id" value="<?php echo e(auth()->user()->school_id); ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select name="semester_id" class="form-select" required>
                        <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sem->id); ?>">
                                <?php echo e($sem->academicYear?->name); ?> — Semester <?php echo e($sem->name); ?>

                                <?php if($sem->is_active): ?> (Aktif) <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="Alasan penguncian..."></textarea>
                </div>
                <div class="alert alert-warning py-2 small">
                    ⚠️ Semua penilaian pada semester ini akan otomatis <strong>dikunci</strong> dan nilai tidak dapat diubah lagi.
                </div>
                <button class="btn btn-danger w-100">🔒 Kunci Periode</button>
            </form>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-3">Periode yang Dikunci</h6>
            <?php $__empty_1 = true; $__currentLoopData = $locks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="d-flex justify-content-between align-items-start border rounded p-2 mb-2">
                <div>
                    <strong class="d-block"><?php echo e($lock->school->name); ?></strong>
                    <small class="text-muted">
                        <?php echo e($lock->semester?->academicYear?->name); ?> — Semester <?php echo e($lock->semester?->name); ?><br>
                        Dikunci oleh: <?php echo e($lock->locker?->name); ?><br>
                        <?php echo e($lock->locked_at?->format('d/m/Y H:i')); ?>

                    </small>
                    <?php if($lock->note): ?>
                        <small class="d-block text-secondary fst-italic"><?php echo e($lock->note); ?></small>
                    <?php endif; ?>
                </div>
                <form method="post" action="<?php echo e(route('period_locks.destroy', $lock)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-warning"
                            onclick="return confirm('Buka kunci periode ini?')">Buka</button>
                </form>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted small">Belum ada periode yang dikunci.</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="col-md-7">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">📋 Audit Log (50 Terakhir)</h6>
            <div class="table-responsive" style="max-height:600px; overflow-y:auto;">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentAudit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $badgeColor = match(true) {
                                str_contains($log->action, 'lock')    => 'dark',
                                str_contains($log->action, 'approv')  => 'primary',
                                str_contains($log->action, 'submit')  => 'warning',
                                str_contains($log->action, 'delete')  => 'danger',
                                str_contains($log->action, 'reopen')  => 'info',
                                default                               => 'secondary',
                            };
                        ?>
                        <tr>
                            <td class="text-nowrap small"><?php echo e($log->created_at->format('d/m H:i')); ?></td>
                            <td class="small"><?php echo e($log->user?->name ?? '—'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($badgeColor); ?>"><?php echo e($log->action); ?></span>
                            </td>
                            <td class="small text-muted">
                                <?php if($log->old_values || $log->new_values): ?>
                                    <?php if(isset($log->new_values['status'])): ?>
                                        → <strong><?php echo e($log->new_values['status']); ?></strong>
                                    <?php elseif(is_array($log->new_values)): ?>
                                        <?php echo e(count($log->new_values)); ?> perubahan
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada log.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/period_locks/index.blade.php ENDPATH**/ ?>