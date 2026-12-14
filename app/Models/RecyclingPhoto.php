<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['photo_path'])]
class RecyclingPhoto extends Model
{
    /**
     * @return BelongsTo<RecyclingRecord, $this>
     */
    public function recyclingRecord(): BelongsTo
    {
        return $this->belongsTo(RecyclingRecord::class);
    }
}
