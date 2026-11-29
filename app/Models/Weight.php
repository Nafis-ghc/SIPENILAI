<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Weight extends Model {
    protected $fillable = ['school_id', 'type', 'weight', 'kkm'];

    protected $casts = [
        'weight' => 'float',
        'kkm'    => 'float',
    ];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }
}