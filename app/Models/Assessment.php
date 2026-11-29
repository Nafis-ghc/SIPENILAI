<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model {
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'semester_id',
        'class_group_id',
        'subject_id',
        'teacher_id',
        'title',
        'type',
        'category',
        'class_name',
        'date',
        'max_score',
        'status',
        'submitted_by',
        'submitted_at',
        'approved_by',
        'approved_at',
        'locked_by',
        'locked_at',
    ];

    protected $casts = [
        'date'         => 'date',
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
        'locked_at'    => 'datetime',
    ];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function academicYear(): BelongsTo {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo {
        return $this->belongsTo(Semester::class);
    }

    public function classGroup(): BelongsTo {
        return $this->belongsTo(ClassGroup::class);
    }

    // Status helpers
    public function isDraft(): bool      { return $this->status === 'draft'; }
    public function isSubmitted(): bool  { return $this->status === 'submitted'; }
    public function isApproved(): bool   { return $this->status === 'approved'; }
    public function isLocked(): bool     { return $this->status === 'locked'; }
    public function isEditable(): bool   { return in_array($this->status, ['draft', 'submitted']); }

    public function statusLabel(): string {
        return match($this->status) {
            'draft'     => 'Draft',
            'submitted' => 'Diajukan',
            'approved'  => 'Disetujui',
            'locked'    => 'Dikunci',
            default     => ucfirst($this->status),
        };
    }

    public function statusBadgeColor(): string {
        return match($this->status) {
            'draft'     => 'secondary',
            'submitted' => 'warning',
            'approved'  => 'primary',
            'locked'    => 'dark',
            default     => 'secondary',
        };
    }

    public function submitter(): BelongsTo { return $this->belongsTo(User::class, 'submitted_by'); }
    public function approver(): BelongsTo  { return $this->belongsTo(User::class, 'approved_by'); }
    public function locker(): BelongsTo    { return $this->belongsTo(User::class, 'locked_by'); }

    public function subject(): BelongsTo {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function guru(): BelongsTo {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function scores(): HasMany {
        return $this->hasMany(Score::class);
    }
}
