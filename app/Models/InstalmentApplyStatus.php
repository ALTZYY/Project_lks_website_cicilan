<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class InstalmentApplyStatus extends Model
{
    protected $fillable = [
        'date',
        'status',
        'instalment_id',
        'society_id',
        'available_month_id',
        'instalment_apply_societies_id',

    ];
    protected $hidden = [
        'created_at',
        'updated_at',
        'instalment_apply_societies_id',
        'available_month_id',
        'instalment_id',
        'society_id',
        'id',
    ];
    protected $table = 'instalment_apply_status';
    public function instalment_apply_societies(): BelongsTo
    {
        return $this->belongsTo(InstalmentApplySociety::class, 'instalment_apply_societies_id');
    }

    public function societies(): BelongsTo
    {
        return $this->BelongsTo(Society::class);
    }

    public function instalment(): BelongsTo
    {
        return $this->BelongsTo(Instalment::class);
    }

    public function available_month(): BelongsTo
    {
        return $this->BelongsTo(AvailableMonth::class);
    }
}
