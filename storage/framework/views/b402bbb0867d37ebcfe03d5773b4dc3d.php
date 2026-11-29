<?php $__env->startSection('content'); ?>
<?php
    $isLocked = $assessment->isLocked();
    $statusLabels = \App\Models\Score::STATUS_LABELS;
    $statusBadges = \App\Models\Score::STATUS_BADGES;
?>

<div class="card p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-1 fw-bold"><?php echo e($assessment->title); ?> — <?php echo e($assessment->subject->name); ?></h5>
            <p class="text-muted mb-0">
                Unit: <strong><?php echo e($assessment->school?->level ?? '-'); ?></strong> ·
                Kelas <strong><?php echo e($assessment->class_name); ?></strong> ·
                Jenis: <span class="badge bg-secondary"><?php echo e($assessment->type); ?></span> ·
                Kategori: <span class="badge bg-info text-dark"><?php echo e($assessment->category); ?></span> ·
                Maksimal: <strong><?php echo e($assessment->max_score); ?></strong> ·
                Guru Pengampu: <strong><?php echo e($assessment->teacher?->name ?? '-'); ?></strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-outline-secondary btn-sm">⬅️ Kembali ke Daftar</a>
        </div>
    </div>

    <?php if($assessment->isLocked()): ?>
        <div class="alert alert-dark mt-3 mb-0">
            🔒 Penilaian ini telah <strong>dikunci</strong> oleh <?php echo e($assessment->locker?->name); ?>

            pada <?php echo e($assessment->locked_at?->format('d/m/Y H:i')); ?>. Nilai tidak dapat diubah.
        </div>
    <?php elseif($assessment->isApproved()): ?>
        <div class="alert alert-primary mt-3 mb-0">
            ✅ Penilaian disetujui oleh <?php echo e($assessment->approver?->name); ?>.
            Siap untuk dikunci melalui halaman Penilaian.
        </div>
    <?php elseif($assessment->isSubmitted()): ?>
        <div class="alert alert-warning mt-3 mb-0">
            📤 Penilaian sudah diajukan, menunggu persetujuan Kepala Sekolah.
        </div>
    <?php endif; ?>

    <hr>

    <!-- Statistik Penilaian -->
    <div class="row g-3 text-center">
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa Rombel</small>
                <span class="fs-5 fw-bold"><?php echo e($totalStudents); ?> Siswa</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Sudah Dinilai</small>
                <span class="fs-5 fw-bold <?php if($gradedCount == $totalStudents && $totalStudents > 0): ?> text-success <?php else: ?> text-primary <?php endif; ?>">
                    <?php echo e($gradedCount); ?> / <?php echo e($totalStudents); ?>

                </span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Belum Dinilai / Status Khusus</small>
                <span class="fs-5 fw-bold text-secondary"><?php echo e($notGradedCount ?? ($totalStudents - $gradedCount)); ?> Siswa</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Nilai</small>
                <span class="fs-5 fw-bold text-info"><?php echo e($avgScore !== null ? $avgScore : '-'); ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h6 class="mb-0 fw-bold">Daftar Input Nilai Siswa</h6>
            <small class="text-muted">Seluruh siswa terdaftar pada rombel otomatis dimuat. Siswa belum dinilai tidak otomatis dianggap 0.</small>
        </div>
        <?php if(!$isLocked && $students->isNotEmpty()): ?>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="isiSemuaNilai()">⚡ Isi Semua Nilai</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="kosongkanSemua()">🧹 Kosongkan Semua</button>
            </div>
        <?php endif; ?>
    </div>

    <?php if($students->isEmpty()): ?>
        <div class="alert alert-warning mb-0">
            Tidak ditemukan data siswa terdaftar untuk rombel/kelas <strong><?php echo e($assessment->class_name); ?></strong> di unit ini.
            Pastikan siswa sudah memiliki enrollment aktif atau kelas yang sesuai.
        </div>
    <?php else: ?>
        <form method="post" action="<?php echo e(route('assessments.scores', $assessment)); ?>" id="scoreForm">
            <?php echo csrf_field(); ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th style="width: 120px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width: 170px;">Nilai (0 - <?php echo e($assessment->max_score); ?>)</th>
                            <th style="width: 200px;">Status</th>
                            <th style="width: 220px;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $rawScore = $s->score_value ?? ($scores[$s->id] ?? null);
                            $currentStatus = $s->score_status ?? ($rawScore !== null ? 'graded' : 'not_graded');
                            $val = ($currentStatus === 'graded' && $rawScore !== null) ? (float) $rawScore : '';
                            $isNonNumeric = in_array($currentStatus, ['absent', 'excused', 'makeup_required', 'not_applicable'], true);
                        ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><code><?php echo e($s->nis); ?></code></td>
                            <td>
                                <strong><?php echo e($s->name); ?></strong>
                                <span class="badge bg-<?php echo e($statusBadges[$currentStatus] ?? 'secondary'); ?> ms-1 row-badge" style="font-size: 0.7rem;">
                                    <?php echo e($statusLabels[$currentStatus] ?? 'Belum Dinilai'); ?>

                                </span>
                            </td>
                            <td>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       max="<?php echo e($assessment->max_score); ?>"
                                       class="form-control score-input <?php if($currentStatus === 'graded' && $val !== ''): ?> border-success <?php endif; ?>"
                                       name="scores[<?php echo e($s->id); ?>]"
                                       value="<?php echo e($val); ?>"
                                       placeholder="Belum dinilai"
                                       <?php if($isLocked || $isNonNumeric): echo 'disabled'; endif; ?>
                                       oninput="onScoreInput(this)">
                            </td>
                            <td>
                                <select name="statuses[<?php echo e($s->id); ?>]"
                                        class="form-select status-select"
                                        <?php if($isLocked): echo 'disabled'; endif; ?>
                                        onchange="onStatusChange(this)">
                                    <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stKey => $stLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($stKey); ?>" <?php if($currentStatus === $stKey): echo 'selected'; endif; ?>><?php echo e($stLabel); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td>
                                <input type="text"
                                       name="notes[<?php echo e($s->id); ?>]"
                                       class="form-control form-control-sm"
                                       value="<?php echo e($s->score_note ?? ''); ?>"
                                       placeholder="Opsional..."
                                       <?php if($isLocked): echo 'disabled'; endif; ?>>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if(!$isLocked): ?>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-muted">Tip: Kosongkan nilai & pilih "Belum Dinilai" jika belum ada nilai; pilih status khusus bila siswa tidak hadir/izin/susulan.</small>
                <button type="submit" class="btn btn-success btn-lg px-4">
                    💾 Simpan Semua Nilai
                </button>
            </div>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<script>
const statusBadgeMap = <?php echo json_encode($statusBadges, 15, 512) ?>;
const statusLabelMap = <?php echo json_encode($statusLabels, 15, 512) ?>;
const nonNumericStatuses = ['absent', 'excused', 'makeup_required', 'not_applicable'];

function updateRowBadge(row, status) {
    const badge = row.querySelector('.row-badge');
    if (!badge) return;
    const badgeCls = statusBadgeMap[status] || 'secondary';
    badge.className = 'badge bg-' + badgeCls + ' ms-1 row-badge';
    badge.style.fontSize = '0.7rem';
    badge.textContent = statusLabelMap[status] || status;
}

function onScoreInput(input) {
    const row = input.closest('tr');
    const select = row.querySelector('.status-select');
    if (input.value.trim() !== '') {
        select.value = 'graded';
        input.classList.add('border-primary');
        updateRowBadge(row, 'graded');
    } else {
        if (select.value === 'graded') {
            select.value = 'not_graded';
        }
        input.classList.remove('border-primary');
        updateRowBadge(row, select.value);
    }
}

function onStatusChange(select) {
    const row = select.closest('tr');
    const input = row.querySelector('.score-input');
    const st = select.value;

    if (nonNumericStatuses.includes(st)) {
        input.value = '';
        input.disabled = true;
        input.classList.remove('border-primary', 'border-success');
    } else {
        input.disabled = false;
        if (st === 'not_graded') {
            input.value = '';
            input.classList.remove('border-primary', 'border-success');
        }
    }
    updateRowBadge(row, st);
}

function isiSemuaNilai() {
    const val = prompt('Masukkan nilai untuk semua siswa (0 - <?php echo e($assessment->max_score); ?>):', '80');
    if (val !== null && val.trim() !== '') {
        const num = parseFloat(val.replace(',', '.'));
        if (!isNaN(num) && num >= 0 && num <= <?php echo e($assessment->max_score); ?>) {
            document.querySelectorAll('.score-input').forEach(input => {
                input.disabled = false;
                input.value = num;
                onScoreInput(input);
            });
        } else {
            alert('Nilai harus berupa angka antara 0 sampai <?php echo e($assessment->max_score); ?>');
        }
    }
}

function kosongkanSemua() {
    if (confirm('Kosongkan semua nilai pada form ini? (Perubahan berlaku setelah Anda menekan Simpan)')) {
        document.querySelectorAll('.score-input').forEach(input => {
            const row = input.closest('tr');
            const select = row.querySelector('.status-select');
            input.disabled = false;
            input.value = '';
            select.value = 'not_graded';
            onScoreInput(input);
        });
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/assessments/score.blade.php ENDPATH**/ ?>