<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AvailableMonth extends Model
{
    protected $hidden = [
        'instalment_id'
    ];
    protected $table = 'available_month';
    public function instalment_apply_status(): HasMany
    {
        return $this->HasMany(InstalmentApplyStatus::class);
    }

    public function instalment(): BelongsTo
    {
        return $this->BelongsTo(Instalment::class);
    }
}
