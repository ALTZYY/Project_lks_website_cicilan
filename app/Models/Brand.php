<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Brand extends Model
{
    protected $hidden = [
        'id'
    ];
    protected $table = 'brand';
    public function instalment(): HasMany
    {
        return $this->HasMany(Instalment::class);
    }
}
