<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'is_default_budget'])]
class Budget extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
