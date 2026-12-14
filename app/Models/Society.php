<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Society extends Authenticatable
{
    use HasApiTokens;
    public $timestamps = false;

    protected $fillable = [
        'id_card_number',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function regional(): BelongsTo
    {
        return $this->belongsTo(Regional::class);
    }

    public function instalment_apply_societies(): HasMany
    {
        return $this->HasMany(InstalmentApplySociety::class);
    }

    public function instalment_apply_status(): HasMany
    {
        return $this->HasMany(InstalmentApplyStatus::class);
    }

    public function validations(): HasMany
    {
        return $this->HasMany(Validation::class);
    }
}
