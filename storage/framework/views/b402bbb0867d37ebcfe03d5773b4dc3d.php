 <?php $__env->startSection('content'); ?>
<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-1 fw-bold"><?php echo e($assessment->title); ?> — <?php echo e($assessment->subject->name); ?></h5>
            <p class="text-muted mb-0">
                Kelas <strong><?php echo e($assessment->class_name); ?></strong> · 
                Jenis: <span class="badge bg-secondary"><?php echo e($assessment->type); ?></span> · 
                Kategori: <span class="badge bg-info text-dark"><?php echo e($assessment->category); ?></span> · 
                Maksimal: <strong><?php echo e($assessment->max_score); ?></strong> ·
                Guru Pengampu: <strong><?php echo e($assessment->teacher?->name ?? '-'); ?></strong>
            </p>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-outline-secondary btn-sm">⬅️ Kembali ke Daftar</a>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
    <hr>
    <!-- Statistik Penilaian -->
    <div class="row g-3 text-center">
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa Kelas</small>
                <span class="fs-5 fw-bold"><?php echo e($totalStudents); ?> Siswa</span>
                <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Status Pengisian</small>
                <span class="fs-5 fw-bold <?php if($gradedCount == $totalStudents && $totalStudents > 0): ?> text-success <?php else: ?> text-warning <?php endif; ?>">
                    <?php echo e($gradedCount); ?> / <?php echo e($totalStudents); ?> Dinilai
                </span>
                <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <div class="col-md-4">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Nilai Kelas</small>
                <span class="fs-5 fw-bold text-primary"><?php echo e($avgScore > 0 ? $avgScore : '-'); ?></span>
                <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
    <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Input Nilai Siswa</h6>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="isiSemuaNilai()">⚡ Isi Cepat Nilai Sama</button>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="kosongkanSemua()">🗑️ Kosongkan Semua</button>
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>

    <?php if($students->isEmpty()): ?>
        <div class="alert alert-warning">
            Tidak ditemukan data siswa untuk kelas <strong><?php echo e($assessment->class_name); ?></strong> di sekolah ini. 
            Pastikan nama kelas di data siswa sesuai dengan nama kelas pada penilaian ini.
            <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
    <?php else: ?>
        <form method="post" action="<?php echo e(route('assessments.scores', $assessment)); ?>" id="scoreForm">
            <?php echo csrf_field(); ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th style="width: 140px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width: 180px;">Nilai (0 - <?php echo e($assessment->max_score); ?>)</th>
                            <th style="width: 140px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $hasScore = isset($scores[$s->id]);
                            $val = $hasScore ? (float)$scores[$s->id] : '';
                        ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><code><?php echo e($s->nis); ?></code></td>
                            <td><strong><?php echo e($s->name); ?></strong></td>
                            <td>
                                <input type="number" 
                                       step="any" 
                                       min="0" 
                                       max="<?php echo e($assessment->max_score); ?>" 
                                       class="form-control score-input <?php if($hasScore): ?> border-success <?php endif; ?>" 
                                       name="scores[<?php echo e($s->id); ?>]" 
                                       value="<?php echo e($val); ?>" 
                                       placeholder="Kosong"
                                       oninput="updateRowStatus(this)">
                            </td>
                            <td>
                                <span class="badge <?php if($hasScore): ?> bg-success <?php else: ?> bg-secondary <?php endif; ?> status-badge">
                                    <?php echo e($hasScore ? 'Sudah Diisi' : 'Belum Diisi'); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-muted">Tip: Kosongkan kotak nilai jika ingin menghapus nilai siswa yang bersangkutan.</small>
                <button type="submit" class="btn btn-success btn-lg px-4">
                    💾 Simpan Semua Nilai
                </button>
                <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>
        </form>
    <?php endif; ?>
    <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>
</div>

<script>
function updateRowStatus(input) {
    const row = input.closest('tr');
    const badge = row.querySelector('.status-badge');
    if (input.value.trim() !== '') {
        badge.className = 'badge bg-success status-badge';
        badge.textContent = 'Akan Disimpan';
        input.classList.add('border-primary');
    } else {
        badge.className = 'badge bg-secondary status-badge';
        badge.textContent = 'Kosong';
        input.classList.remove('border-primary');
    }
}

function isiSemuaNilai() {
    const val = prompt('Masukkan nilai untuk semua siswa (0 - <?php echo e($assessment->max_score); ?>):', '80');
    if (val !== null && val.trim() !== '') {
        const num = parseFloat(val.replace(',', '.'));
        if (!isNaN(num) && num >= 0 && num <= <?php echo e($assessment->max_score); ?>) {
            document.querySelectorAll('.score-input').forEach(input => {
                input.value = num;
                updateRowStatus(input);
            });
        } else {
            alert('Nilai harus berupa angka antara 0 sampai <?php echo e($assessment->max_score); ?>');
        }
    }
}

function kosongkanSemua() {
    if (confirm('Kosongkan semua nilai pada form ini? (Nilai di database akan dihapus setelah Anda menekan Simpan)')) {
        document.querySelectorAll('.score-input').forEach(input => {
            input.value = '';
            updateRowStatus(input);
        });
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/assessments/score.blade.php ENDPATH**/ ?>