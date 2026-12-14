<?php

namespace App\Http\Controllers;

use App\Enums\RecyclingStatus;
use App\Http\Requests\StoreRecyclingRecordRequest;
use App\Http\Requests\VerifyRecyclingRecordRequest;
use App\Models\RecyclingRecord;
use App\Support\PhotoUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Recycling drop-offs: residents log them, management confirms the weight.
 */
class RecyclingController extends Controller
{
    /**
     * Residents see their own history and reward. Management sees every drop-off,
     * with the ones waiting for verification first.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $canVerify = $user->role->canVerifyRecycling();
        $status = RecyclingStatus::tryFrom((string) $request->query('status'));

        $records = RecyclingRecord::query()
            ->visibleTo($user)
            ->with(['user:id,name,block_number,house_number', 'photos:id,recycling_record_id'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($canVerify && ! $status, fn ($query) => $query->orderByRaw(
                'case when status = ? then 0 else 1 end',
                [RecyclingStatus::Pending->value],
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $myVerified = $user->recyclingRecords()->verified()->get();

        return view('recycling.index', [
            'records' => $records,
            'status' => $status,
            'canVerify' => $canVerify,
            'pendingCount' => RecyclingRecord::query()->visibleTo($user)->where('status', RecyclingStatus::Pending)->count(),
            'totals' => [
                'verified_kg' => (float) $myVerified->sum('verified_weight_kg'),
                'pending_kg' => (float) $user->recyclingRecords()->where('status', RecyclingStatus::Pending)->sum('weight_kg'),
                'reward' => (float) $myVerified->sum('money_earned'),
            ],
            'breakdown' => $this->materialBreakdown($myVerified),
        ]);
    }

    public function create(): View
    {
        return view('recycling.create');
    }

    public function store(StoreRecyclingRecordRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $record = $request->user()->recyclingRecords()->create([
                'material_type' => $request->validated('material_type'),
                'weight_kg' => $request->validated('weight_kg'),
                'status' => RecyclingStatus::Pending,
                'money_earned' => 0,
            ]);

            foreach ($request->file('photos', []) as $photo) {
                $record->photos()->create(PhotoUpload::attributes($photo));
            }
        });

        return redirect()
            ->route('recycling.index')
            ->with('status', __('Drop-off logged. Management will confirm the weight at the collection point.'));
    }

    /**
     * Confirm a drop-off at the weight management measured, or reject it with a reason.
     * The proposed reward is always calculated from the verified weight.
     */
    public function verify(VerifyRecyclingRecordRequest $request, RecyclingRecord $recycling): RedirectResponse
    {
        if ($request->validated('decision') === 'reject') {
            $recycling->update([
                'status' => RecyclingStatus::Rejected,
                'verified_at' => now(),
                'verified_by' => $request->user()->id,
                'verifier_note' => $request->validated('verifier_note'),
                'money_earned' => 0,
            ]);

            return back()->with('status', __('Drop-off rejected. The resident can see your reason.'));
        }

        $weight = (float) $request->validated('verified_weight_kg');
        $reward = RecyclingRecord::rewardFor($recycling->material_type, $weight);

        $recycling->update([
            'status' => RecyclingStatus::Verified,
            'verified_weight_kg' => $weight,
            'money_earned' => $reward,
            'verified_at' => now(),
            'verified_by' => $request->user()->id,
            'verifier_note' => $request->validated('verifier_note'),
        ]);

        return back()->with('status', __('Verified :kg kg. Proposed reward: :currency :reward.', [
            'kg' => number_format($weight, 2),
            'currency' => config('wastewise.currency'),
            'reward' => number_format($reward, 2),
        ]));
    }

    /**
     * Residents can remove a drop-off until it has been verified.
     */
    public function destroy(RecyclingRecord $recycling): RedirectResponse
    {
        $this->authorize('delete', $recycling);

        $recycling->delete();

        return redirect()->route('recycling.index')->with('status', __('Drop-off removed.'));
    }

    /**
     * Verified kilograms per material, largest first.
     *
     * @param  Collection<int, RecyclingRecord>  $verified
     * @return Collection<string, array{label: string, kg: float, share: float}>
     */
    private function materialBreakdown(Collection $verified): Collection
    {
        $total = (float) $verified->sum('verified_weight_kg');

        return $verified
            ->groupBy('material_type')
            ->map(function (Collection $group, string $material) use ($total): array {
                $kg = (float) $group->sum('verified_weight_kg');

                return [
                    'label' => config("wastewise.materials.{$material}.label", ucfirst($material)),
                    'kg' => $kg,
                    'share' => $total > 0 ? round($kg / $total * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('kg');
    }
}
