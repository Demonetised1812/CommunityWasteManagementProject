<?php

namespace App\Services;

use App\Models\GuideItem;
use Illuminate\Support\Collection;

/**
 * The outcome of matching a resident's item description against the guide list.
 */
final readonly class GuideMatch
{
    public const Matched = 'matched';

    public const Ambiguous = 'ambiguous';

    public const NoMatch = 'no_match';

    /**
     * @param  Collection<int, GuideItem>  $candidates
     */
    public function __construct(
        public string $query,
        public string $outcome,
        public ?GuideItem $item,
        public Collection $candidates,
        public bool $usedAi,
        public bool $aiUnavailable,
    ) {}

    public function isMatched(): bool
    {
        return $this->outcome === self::Matched;
    }

    public function isAmbiguous(): bool
    {
        return $this->outcome === self::Ambiguous;
    }

    public function isNoMatch(): bool
    {
        return $this->outcome === self::NoMatch;
    }
}
