<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Validation extends Model
{
    protected $fillable = [
        'validator_id',
        'status',
        'validator_notes',
        'job',
        'job_description',
        'income',
        'reason_accepted',
    ];

    public function validators(): BelongsTo
    {
        return $this->belongsTo(Validator::class, 'validator_id');
    }

    public function societies(): belongsTo
    {
        return $this->belongsTo(Society::class);
    }
}
