<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'block_number', 'house_number', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'block_number' => 'integer',
        ];
    }

    /**
     * @return HasMany<RecyclingRecord, $this>
     */
    public function recyclingRecords(): HasMany
    {
        return $this->hasMany(RecyclingRecord::class);
    }

    /**
     * @return HasMany<Report, $this>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isStaff(): bool
    {
        return $this->role->isStaff();
    }

    /**
     * Human readable household reference, e.g. "Block 3 · No. 12".
     */
    protected function householdLabel(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->block_number === null && blank($this->house_number)) {
                return null;
            }

            return collect([
                $this->block_number !== null ? __('Block :block', ['block' => $this->block_number]) : null,
                filled($this->house_number) ? __('No. :house', ['house' => $this->house_number]) : null,
            ])->filter()->implode(' · ');
        });
    }

    /**
     * Initials used by avatar placeholders.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $source = filled($this->name) ? $this->name : $this->email;

            return collect(preg_split('/[\s@._-]+/', (string) $source))
                ->filter()
                ->take(2)
                ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                ->implode('');
        });
    }
}
