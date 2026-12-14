<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Residents see their own reports; cleaners and management see the whole community queue.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = ReportStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('q'));

        $base = Report::query()->visibleTo($user);

        $reports = (clone $base)
            ->with(['user:id,name,block_number,house_number', 'photos:id,report_id'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('description', 'like', "%{$search}%")
                        ->orWhere('location_detail', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reporting.index', [
            'reports' => $reports,
            'counts' => (clone $base)->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'status' => $status,
            'search' => $search,
            'isStaffView' => $user->role->canHandleReports(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('reporting.create', ['defaultBlock' => $request->user()->block_number]);
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = DB::transaction(function () use ($request): Report {
            $report = $request->user()->reports()->create([
                ...$request->safe()->only(['category', 'block_number', 'location_detail', 'description']),
                'status' => ReportStatus::Pending,
            ]);

            $report->statusUpdates()->create([
                'user_id' => $request->user()->id,
                'status' => ReportStatus::Pending,
                'note' => 'Report submitted.',
            ]);

            foreach ($request->file('photos', []) as $photo) {
                /** @var UploadedFile $photo */
                $report->photos()->create([
                    'photo_path' => $photo->store("uploads/reports/{$report->id}", config('wastewise.uploads.disk')),
                ]);
            }

            return $report;
        });

        return redirect()->route('report.show', $report)->with('status', "Report {$report->reference} submitted. We'll keep you posted here.");
    }

    public function show(Report $report): View
    {
        $this->authorize('view', $report);

        $report->load(['user:id,name,block_number,house_number', 'assignee:id,name', 'photos', 'statusUpdates.user:id,name,role']);

        return view('reporting.show', ['report' => $report]);
    }

    public function updateStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $status = $request->enum('status', ReportStatus::class);

        DB::transaction(function () use ($request, $report, $status): void {
            $report->update([
                'status' => $status,
                'assigned_to' => $report->assigned_to ?? $request->user()->id,
                'resolved_at' => $status === ReportStatus::Resolved ? now() : null,
            ]);

            $report->statusUpdates()->create([
                'user_id' => $request->user()->id,
                'status' => $status,
                'note' => $request->validated('note'),
            ]);
        });

        return back()->with('status', "{$report->reference} marked as {$status->label()}.");
    }

    public function destroy(Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        Storage::disk(config('wastewise.uploads.disk'))->deleteDirectory("uploads/reports/{$report->id}");
        $report->delete();

        return redirect()->route('report.index')->with('status', 'Report withdrawn.');
    }
}
