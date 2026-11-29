<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model {
    protected $fillable = [
        'school_id',
        'code',
        'name',
    ];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function assessments(): HasMany {
        return $this->hasMany(Assessment::class);
    }

    public function teachers(): HasMany {
        return $this->hasMany(User::class, 'subject_id');
    }
}
