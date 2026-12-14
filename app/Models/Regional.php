<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regional extends Model
{
    public function societies(): HasMany
    {
        return $this->HasMany(Society::class);
    }
}
