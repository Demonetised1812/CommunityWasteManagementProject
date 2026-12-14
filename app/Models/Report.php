<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category', 'block_number', 'location_detail', 'description', 'status', 'resolved_at', 'assigned_to'])]
class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'resolved_at' => 'datetime',
            'block_number' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return HasMany<ReportPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class);
    }

    /**
     * @return HasMany<ReportStatusUpdate, $this>
     */
    public function statusUpdates(): HasMany
    {
        return $this->hasMany(ReportStatusUpdate::class)->latest('id');
    }

    /**
     * Limit the query to reports the given user may see.
     *
     * @param  Builder<Report>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->role->canHandleReports()) {
            $query->whereBelongsTo($user);
        }
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => __(config("wastewise.report_categories.{$this->category}.label", 'Other')),
        );
    }

    protected function categoryIcon(): Attribute
    {
        return Attribute::get(
            fn (): string => config("wastewise.report_categories.{$this->category}.icon", 'more'),
        );
    }

    protected function reference(): Attribute
    {
        return Attribute::get(fn (): string => 'WR-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT));
    }
}
