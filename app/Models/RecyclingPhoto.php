<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A photo attached to a recycling drop-off.
 *
 * The image itself is stored base64-encoded in the `data` column. It is
 * hidden from serialisation and only served through PhotoController.
 */
#[Fillable(['mime_type', 'data'])]
#[Hidden(['data'])]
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
