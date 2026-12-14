<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instalment extends Model
{
    protected $hidden = [
        'brand_id'
    ];
    protected $table = 'instalment';

    public function brand(): BelongsTo
    {
        return $this->BelongsTo(Brand::class, 'brand_id');
    }
    public function instalment_apply_societies(): HasMany
    {
        return $this->HasMany(InstalmentApplySociety::class, 'instalment_id');
    }
    public function instalment_apply_status(): HasMany
    {
        return $this->HasMany(InstalmentApplyStatus::class, 'instalment_id');
    }
    public function available_month(): HasMany
    {
        return $this->HasMany(AvailableMonth::class, 'instalment_id');
    }
}
