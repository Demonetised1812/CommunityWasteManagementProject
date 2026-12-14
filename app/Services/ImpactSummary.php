<?php

namespace App\Services;

use App\Enums\RecyclingStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\RecyclingRecord;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Aggregated, anonymous community results for the Demo Day impact board.
 *
 * Totals never include names, addresses or photos. Households are identified
 * by block and house number so two residents of one home are counted once.
 */
class ImpactSummary
{
    /**
     * @return array{
     *     from: Carbon|null,
     *     to: Carbon,
     *     verified_kg: float,
     *     pending_kg: float,
     *     verified_dropoffs: int,
     *     participating_households: int,
     *     registered_households: int,
     *     participation_rate: int,
     *     reports_submitted: int,
     *     reports_resolved: int,
     *     reports_open: int,
     *     resolution_rate: int,
     *     average_resolution_hours: float|null,
     *     proposed_rewards: float,
     *     materials: Collection<string, array{label: string, kg: float, share: float}>
     * }
     */
    public function build(?Carbon $from = null, ?Carbon $to = null): array
    {
        $to = ($to ?? now())->copy()->endOfDay();
        $from = $from?->copy()->startOfDay();

        $records = RecyclingRecord::query()
            ->with('user:id,block_number,house_number')
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from))
            ->where('created_at', '<=', $to)
            ->get();

        $verified = $records->where('status', RecyclingStatus::Verified);

        $reports = Report::query()
            ->when($from, fn ($query) => $query->where('created_at', '>=', $from))
            ->where('created_at', '<=', $to)
            ->get(['id', 'status', 'created_at', 'resolved_at']);

        $resolved = $reports->where('status', ReportStatus::Resolved);

        $registeredHouseholds = User::query()
            ->where('role', UserRole::Resident)
            ->get(['id', 'block_number', 'house_number'])
            ->map(fn (User $user): string => $this->householdKey($user))
            ->unique()
            ->count();

        $participating = $verified
            ->map(fn (RecyclingRecord $record): string => $this->householdKey($record->user))
            ->unique()
            ->count();

        $verifiedKg = (float) $verified->sum(fn (RecyclingRecord $record): float => (float) $record->verified_weight_kg);

        $materials = $verified
            ->groupBy('material_type')
            ->map(fn (Collection $group, string $material): array => [
                'label' => config("wastewise.materials.{$material}.label", ucfirst($material)),
                'kg' => round((float) $group->sum(fn (RecyclingRecord $record): float => (float) $record->verified_weight_kg), 2),
                'share' => 0.0,
            ])
            ->sortByDesc('kg')
            ->map(fn (array $row): array => [...$row, 'share' => $verifiedKg > 0 ? round($row['kg'] / $verifiedKg * 100, 1) : 0.0]);

        $resolutionHours = $resolved
            ->filter(fn (Report $report): bool => $report->resolved_at !== null)
            ->map(fn (Report $report): float => $report->created_at->diffInMinutes($report->resolved_at) / 60);

        $earliest = $from ?? collect([$records->min('created_at'), $reports->min('created_at')])->filter()->min();

        return [
            'from' => $earliest ? Carbon::parse($earliest) : null,
            'to' => $to,
            'verified_kg' => round($verifiedKg, 2),
            'pending_kg' => round((float) $records->where('status', RecyclingStatus::Pending)->sum(fn (RecyclingRecord $record): float => (float) $record->weight_kg), 2),
            'verified_dropoffs' => $verified->count(),
            'participating_households' => $participating,
            'registered_households' => $registeredHouseholds,
            'participation_rate' => $registeredHouseholds > 0 ? (int) round($participating / $registeredHouseholds * 100) : 0,
            'reports_submitted' => $reports->count(),
            'reports_resolved' => $resolved->count(),
            'reports_open' => $reports->count() - $resolved->count(),
            'resolution_rate' => $reports->count() > 0 ? (int) round($resolved->count() / $reports->count() * 100) : 0,
            'average_resolution_hours' => $resolutionHours->isEmpty() ? null : round($resolutionHours->avg(), 1),
            'proposed_rewards' => round((float) $verified->sum(fn (RecyclingRecord $record): float => (float) $record->money_earned), 2),
            'materials' => $materials,
        ];
    }

    private function householdKey(?User $user): string
    {
        if ($user === null) {
            return 'unknown';
        }

        if ($user->block_number === null && blank($user->house_number)) {
            return "user:{$user->id}";
        }

        return 'household:'.$user->block_number.'/'.Str::lower(trim((string) $user->house_number));
    }
}
