<?php

namespace App\Models;

use App\Enums\RecyclingStatus;
use Database\Factories\RecyclingRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['material_type', 'weight_kg', 'verified_weight_kg', 'money_earned', 'status', 'verified_at', 'verified_by', 'verifier_note'])]
class RecyclingRecord extends Model
{
    /** @use HasFactory<RecyclingRecordFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RecyclingStatus::class,
            'weight_kg' => 'decimal:2',
            'verified_weight_kg' => 'decimal:2',
            'money_earned' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Proposed reward for a verified weight of a material, using the sample rate.
     */
    public static function rewardFor(string $materialType, float $weightKg): float
    {
        $rate = (float) config("wastewise.materials.{$materialType}.rate", 0);

        return round($rate * $weightKg, 2);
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
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * @return HasMany<RecyclingPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(RecyclingPhoto::class);
    }

    /**
     * @param  Builder<RecyclingRecord>  $query
     */
    public function scopeVerified(Builder $query): void
    {
        $query->where('status', RecyclingStatus::Verified);
    }

    /**
     * Limit the query to records the given user may see.
     *
     * @param  Builder<RecyclingRecord>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->role->canVerifyRecycling()) {
            $query->whereBelongsTo($user);
        }
    }

    protected function materialLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => __(config("wastewise.materials.{$this->material_type}.label", ucfirst((string) $this->material_type))),
        );
    }

    /**
     * Weight shown to residents: the verified weight once confirmed, otherwise the logged weight.
     */
    protected function effectiveWeight(): Attribute
    {
        return Attribute::get(fn (): float => (float) ($this->verified_weight_kg ?? $this->weight_kg));
    }
}
