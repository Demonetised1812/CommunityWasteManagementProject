<?php

namespace App\Services;

use App\Models\GuideItem;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Matches a free-text item description ("empty drink can") to an entry in the
 * accepted-materials list.
 *
 * Only the description and the list of item names are ever sent to the AI
 * model: no account, household or photo data. If the model is not configured
 * or fails, local keyword matching is used instead.
 *
 * The API key is only ever sent in the Authorization header, only over HTTPS,
 * and is never logged or shown to users.
 */
class RecyclingGuideMatcher
{
    /**
     * Words that describe an item's condition rather than what it is.
     *
     * @var list<string>
     */
    private const STOPWORDS = [
        'a', 'an', 'the', 'my', 'of', 'and', 'or', 'with', 'for', 'some', 'this', 'that', 'is', 'can i', 'i',
        'empty', 'old', 'used', 'dirty', 'clean', 'small', 'big', 'large', 'broken', 'half', 'full', 'recycle', 'it',
    ];

    public function match(string $query): GuideMatch
    {
        $query = Str::of($query)->squish()->limit(120, '')->toString();
        $items = GuideItem::query()->orderBy('name')->get();

        if ($this->aiIsConfigured()) {
            try {
                return $this->matchWithAi($query, $items);
            } catch (Throwable $exception) {
                // Log the error type and HTTP status only. Exception messages can
                // include request or response details, so they are never logged.
                Log::warning('Recycling guide AI unavailable, using keyword matching.', [
                    'error' => class_basename($exception),
                    'status' => $exception instanceof RequestException ? $exception->response->status() : null,
                ]);

                return $this->matchWithKeywords($query, $items, aiUnavailable: true);
            }
        }

        return $this->matchWithKeywords($query, $items, aiUnavailable: false);
    }

    /**
     * The AI is only used when it is switched on, a key is set, and the
     * endpoint uses HTTPS, so the key can never travel unencrypted.
     */
    public function aiIsConfigured(): bool
    {
        return config('wastewise.ai.enabled')
            && filled(config('wastewise.ai.api_key'))
            && str_starts_with((string) config('wastewise.ai.base_url'), 'https://');
    }

    /**
     * @param  Collection<int, GuideItem>  $items
     */
    private function matchWithAi(string $query, Collection $items): GuideMatch
    {
        $catalogue = $items->map(fn (GuideItem $item): string => "{$item->id}: {$item->name}".($item->keywords ? " ({$item->keywords})" : ''))->implode("\n");

        $response = Http::baseUrl(rtrim((string) config('wastewise.ai.base_url'), '/'))
            ->withToken((string) config('wastewise.ai.api_key'))
            ->timeout((int) config('wastewise.ai.timeout'))
            ->acceptJson()
            ->post('/chat/completions', [
                'model' => config('wastewise.ai.model'),
                'temperature' => 0,
                // Structured output: the model must reply in exactly this shape.
                'response_format' => [
                    'type' => 'json_schema',
                    'json_schema' => [
                        'name' => 'guide_match',
                        'schema' => [
                            'type' => 'object',
                            'properties' => [
                                'match_id' => ['type' => 'integer'],
                                'candidate_ids' => ['type' => 'array', 'items' => ['type' => 'integer']],
                                'confidence' => ['type' => 'string', 'enum' => ['high', 'low']],
                            ],
                            'required' => ['match_id', 'candidate_ids', 'confidence'],
                        ],
                    ],
                ],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You match a household item description to a recycling guide list. Reply with JSON only: {\"match_id\": number, \"candidate_ids\": number[], \"confidence\": \"high\"|\"low\"}. Use match_id only when one list item clearly describes the same thing (confidence high). If two or more items could fit, set match_id to 0 and list up to 3 candidate_ids. If nothing fits, set match_id to 0 and return an empty candidate_ids array. Never invent ids.\n\nList:\n{$catalogue}",
                    ],
                    ['role' => 'user', 'content' => $query],
                ],
            ])
            ->throw();

        $decoded = json_decode((string) $response->json('choices.0.message.content'), true, flags: JSON_THROW_ON_ERROR);

        $byId = $items->keyBy('id');
        // 0 (or null) means "no single match".
        $matchId = empty($decoded['match_id']) ? null : $decoded['match_id'];
        $candidates = collect($decoded['candidate_ids'] ?? [])
            ->map(fn (mixed $id): ?GuideItem => $byId->get((int) $id))
            ->filter()
            ->take(3)
            ->values();

        if ($matchId !== null && $byId->has((int) $matchId) && ($decoded['confidence'] ?? 'low') === 'high') {
            return new GuideMatch($query, GuideMatch::Matched, $byId->get((int) $matchId), collect(), usedAi: true, aiUnavailable: false);
        }

        if ($matchId !== null && $byId->has((int) $matchId)) {
            $candidates = $candidates->prepend($byId->get((int) $matchId))->unique('id')->take(3)->values();
        }

        return new GuideMatch(
            $query,
            $candidates->isEmpty() ? GuideMatch::NoMatch : GuideMatch::Ambiguous,
            null,
            $candidates,
            usedAi: true,
            aiUnavailable: false,
        );
    }

    /**
     * @param  Collection<int, GuideItem>  $items
     */
    private function matchWithKeywords(string $query, Collection $items, bool $aiUnavailable): GuideMatch
    {
        $normalisedQuery = ' '.$this->normalise($query).' ';
        $queryTokens = $this->tokens($query);

        $scored = $items
            ->map(function (GuideItem $item) use ($normalisedQuery, $queryTokens): array {
                $nameTokens = $this->tokens($item->name);
                $keywordTokens = $this->tokens((string) $item->keywords);
                $phrases = collect(explode(',', (string) $item->keywords))
                    ->push($item->name)
                    ->map(fn (string $phrase): string => $this->normalise($phrase))
                    ->filter(fn (string $phrase): bool => str_contains($phrase, ' '));

                $score = 0;

                foreach ($queryTokens as $token) {
                    $score += match (true) {
                        in_array($token, $nameTokens, true) => 2,
                        in_array($token, $keywordTokens, true) => 1,
                        default => 0,
                    };
                }

                foreach ($phrases as $phrase) {
                    if (str_contains($normalisedQuery, " {$phrase} ")) {
                        $score += 3;
                    }
                }

                return ['item' => $item, 'score' => $score];
            })
            ->filter(fn (array $entry): bool => $entry['score'] > 0)
            ->sortByDesc('score')
            ->values();

        if ($scored->isEmpty()) {
            return new GuideMatch($query, GuideMatch::NoMatch, null, collect(), usedAi: false, aiUnavailable: $aiUnavailable);
        }

        $top = $scored->first()['score'];
        $close = $scored->filter(fn (array $entry): bool => $entry['score'] >= $top * 0.75);

        if ($close->count() === 1 && $top >= 2) {
            return new GuideMatch($query, GuideMatch::Matched, $scored->first()['item'], collect(), usedAi: false, aiUnavailable: $aiUnavailable);
        }

        return new GuideMatch(
            $query,
            GuideMatch::Ambiguous,
            null,
            $scored->take(3)->pluck('item')->values(),
            usedAi: false,
            aiUnavailable: $aiUnavailable,
        );
    }

    private function normalise(string $text): string
    {
        return collect($this->rawTokens($text))->implode(' ');
    }

    /**
     * @return list<string>
     */
    private function rawTokens(string $text): array
    {
        return collect(preg_split('/[^a-z0-9]+/', Str::lower($text)))
            ->filter()
            ->map(fn (string $token): string => Str::singular($token))
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    private function tokens(string $text): array
    {
        return collect($this->rawTokens($text))
            ->reject(fn (string $token): bool => in_array($token, self::STOPWORDS, true) || strlen($token) < 2)
            ->unique()
            ->values()
            ->all();
    }
}
