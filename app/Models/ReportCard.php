<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCard extends Model {
    protected $fillable = [
        'student_id',
        'school_id',
        'academic_year_id',
        'semester_id',
        'class_name',
        'status',
        'version',
        'homeroom_note',
        'finalized_by',
        'finalized_at',
        'snapshot',
    ];

    protected $casts = [
        'finalized_at' => 'datetime',
        'snapshot'     => 'array',
    ];

    public function student(): BelongsTo {
        return $this->belongsTo(Student::class);
    }

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function academicYear(): BelongsTo {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo {
        return $this->belongsTo(Semester::class);
    }

    public function finalizer(): BelongsTo {
        return $this->belongsTo(User::class, 'finalized_by');
    }

    public function isFinal(): bool {
        return $this->status === 'final';
    }
}
