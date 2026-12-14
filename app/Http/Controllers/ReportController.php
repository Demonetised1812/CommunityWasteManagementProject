<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Report;
use App\Support\PhotoUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Waste reports: residents file and follow them, cleaners resolve them.
 */
class ReportController extends Controller
{
    /**
     * List reports. Residents see their own; cleaners and management see everyone's.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = ReportStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('q'));

        $reports = Report::query()
            ->visibleTo($user)
            ->with('user:id,name,block_number,house_number')
            ->withCount('photos')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhere('location_detail', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Number of reports in each status, for the filter tabs.
        $counts = Report::query()
            ->visibleTo($user)
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
            'isStaffView' => $user->role->canHandleReports(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('reports.create', ['defaultBlock' => $request->user()->block_number]);
    }

    /**
     * Save a new report with its photos and the first entry in its timeline.
     */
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
                $report->photos()->create(PhotoUpload::attributes($photo));
            }

            return $report;
        });

        return redirect()
            ->route('report.show', $report)
            ->with('status', __('Thanks! Report :reference has been sent to the cleaning crew.', ['reference' => $report->reference]));
    }

    public function show(Report $report): View
    {
        $this->authorize('view', $report);

        $report->load([
            'user:id,name,block_number,house_number',
            'assignee:id,name',
            'photos:id,report_id',
            'statusUpdates.user:id,name,role',
        ]);

        return view('reports.show', ['report' => $report]);
    }

    /**
     * Move a report to a new status and record who did it in the timeline.
     */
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

        return back()->with('status', __(':reference marked as :status.', ['reference' => $report->reference, 'status' => $status->label()]));
    }

    /**
     * Residents can withdraw a report until the crew has started on it.
     */
    public function destroy(Report $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $report->delete();

        return redirect()->route('report.index')->with('status', __('Report withdrawn.'));
    }
}
