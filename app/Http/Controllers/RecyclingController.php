<?php

namespace App\Http\Controllers;

use App\Enums\RecyclingStatus;
use App\Http\Requests\StoreRecyclingRecordRequest;
use App\Http\Requests\VerifyRecyclingRecordRequest;
use App\Models\GuideItem;
use App\Models\RecyclingRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RecyclingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isVerifier = $user->role->canVerifyRecycling();
        $status = RecyclingStatus::tryFrom((string) $request->query('status'));

        $mine = $user->recyclingRecords()->get();
        $verified = $mine->where('status', RecyclingStatus::Verified);

        $records = RecyclingRecord::query()
            ->visibleTo($user)
            ->with(['user:id,name,block_number,house_number', 'photos:id,recycling_record_id'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($isVerifier && ! $status, fn ($query) => $query->orderByRaw('case when status = ? then 0 else 1 end', [RecyclingStatus::Pending->value]))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('recycling.index', [
            'records' => $records,
            'status' => $status,
            'isVerifier' => $isVerifier,
            'pendingCount' => RecyclingRecord::query()->visibleTo($user)->where('status', RecyclingStatus::Pending)->count(),
            'totals' => [
                'verified_kg' => (float) $verified->sum('verified_weight_kg'),
                'pending_kg' => (float) $mine->where('status', RecyclingStatus::Pending)->sum('weight_kg'),
                'reward' => (float) $verified->sum('money_earned'),
                'dropoffs' => $mine->count(),
            ],
            'breakdown' => $this->materialBreakdown($verified),
            'guideItemCount' => GuideItem::count(),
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
                /** @var UploadedFile $photo */
                $record->photos()->create([
                    'photo_path' => $photo->store("uploads/recycling/{$record->id}", config('wastewise.uploads.disk')),
                ]);
            }
        });

        return redirect()->route('recycling.index')->with('status', 'Drop-off logged. A verifier will confirm the weight at the collection point.');
    }

    /**
     * Confirm (optionally correcting) or reject a logged drop-off and calculate its proposed reward.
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

            return back()->with('status', 'Drop-off rejected. The resident can see your note.');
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

        return back()->with('status', sprintf('Verified %.2f kg · proposed reward %s %.2f.', $weight, config('wastewise.currency'), $reward));
    }

    public function destroy(RecyclingRecord $recycling): RedirectResponse
    {
        $this->authorize('delete', $recycling);

        Storage::disk(config('wastewise.uploads.disk'))->deleteDirectory("uploads/recycling/{$recycling->id}");
        $recycling->delete();

        return redirect()->route('recycling.index')->with('status', 'Drop-off removed.');
    }

    /**
     * @param  Collection<int, RecyclingRecord>  $verified
     * @return Collection<string, array{label: string, kg: float, share: float}>
     */
    private function materialBreakdown(Collection $verified): Collection
    {
        $total = (float) $verified->sum('verified_weight_kg');

        return $verified
            ->groupBy('material_type')
            ->map(fn (Collection $group, string $material): array => [
                'label' => config("wastewise.materials.{$material}.label", ucfirst($material)),
                'kg' => (float) $group->sum('verified_weight_kg'),
                'share' => $total > 0 ? round((float) $group->sum('verified_weight_kg') / $total * 100, 1) : 0.0,
            ])
            ->sortByDesc('kg');
    }
}
