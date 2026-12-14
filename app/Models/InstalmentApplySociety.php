<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstalmentApplySociety extends Model
{
    protected $fillable = [
        'instalment_id',
        'available_month',
        'notes',
    ];
    protected $hidden = [
        'society_id',
        'instalment_id',
        'created_at',
        'updated_at',
        'id',
    ];
    protected $table = 'instalment_apply_societies';
    public function societies(): BelongsTo
    {
        return $this->BelongsTo(Society::class);
    }

    public function instalment(): BelongsTo
    {
        return $this->BelongsTo(Instalment::class);
    }

    public function instalment_apply_status(): HasMany
    {
        return $this->hasMany(InstalmentApplyStatus::class, 'instalment_apply_societies_id');
    }
}