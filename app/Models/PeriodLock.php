<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodLock extends Model {
    protected $fillable = ['school_id', 'semester_id', 'locked_by', 'locked_at', 'note'];

    protected $casts = ['locked_at' => 'datetime'];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function semester(): BelongsTo {
        return $this->belongsTo(Semester::class);
    }

    public function locker(): BelongsTo {
        return $this->belongsTo(User::class, 'locked_by');
    }
}
