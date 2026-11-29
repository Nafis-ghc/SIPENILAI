<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    public const STATUS_NOT_GRADED      = 'not_graded';
    public const STATUS_GRADED          = 'graded';
    public const STATUS_ABSENT          = 'absent';
    public const STATUS_EXCUSED         = 'excused';
    public const STATUS_MAKEUP_REQUIRED = 'makeup_required';
    public const STATUS_NOT_APPLICABLE  = 'not_applicable';

    public const STATUSES = [
        self::STATUS_NOT_GRADED,
        self::STATUS_GRADED,
        self::STATUS_ABSENT,
        self::STATUS_EXCUSED,
        self::STATUS_MAKEUP_REQUIRED,
        self::STATUS_NOT_APPLICABLE,
    ];

    public const STATUS_LABELS = [
        self::STATUS_NOT_GRADED      => 'Belum Dinilai',
        self::STATUS_GRADED          => 'Sudah Dinilai',
        self::STATUS_ABSENT          => 'Tidak Hadir',
        self::STATUS_EXCUSED         => 'Izin',
        self::STATUS_MAKEUP_REQUIRED => 'Susulan',
        self::STATUS_NOT_APPLICABLE  => 'Tidak Mengikuti',
    ];

    public const STATUS_BADGES = [
        self::STATUS_NOT_GRADED      => 'secondary',
        self::STATUS_GRADED          => 'success',
        self::STATUS_ABSENT          => 'danger',
        self::STATUS_EXCUSED         => 'info text-dark',
        self::STATUS_MAKEUP_REQUIRED => 'warning text-dark',
        self::STATUS_NOT_APPLICABLE  => 'dark',
    ];

    protected $fillable = [
        'assessment_id',
        'student_id',
        'score',
        'status',
        'attendance_status',
        'note',
    ];

    protected $casts = [
        'score' => 'float',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status ?? self::STATUS_NOT_GRADED] ?? 'Belum Dinilai';
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGES[$this->status ?? self::STATUS_NOT_GRADED] ?? 'secondary';
    }
}
