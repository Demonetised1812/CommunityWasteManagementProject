<?php

namespace App\Http\Controllers;

use App\Enums\RecyclingStatus;
use App\Enums\ReportStatus;
use App\Models\RecyclingRecord;
use App\Models\Report;
use App\Services\ImpactSummary;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ImpactSummary $impact): View
    {
        $user = $request->user();

        $myRecycling = $user->recyclingRecords()->latest()->get();
        $myReports = $user->reports()->latest()->get();

        $data = [
            'user' => $user,
            'impact' => $impact->build(),
            'myReports' => $myReports->take(5),
            'myRecycling' => $myRecycling->take(5),
            'myStats' => [
                'open_reports' => $myReports->filter(fn (Report $report): bool => $report->status->isOpen())->count(),
                'resolved_reports' => $myReports->where('status', ReportStatus::Resolved)->count(),
                'verified_kg' => (float) $myRecycling->where('status', RecyclingStatus::Verified)->sum('verified_weight_kg'),
                'pending_kg' => (float) $myRecycling->where('status', RecyclingStatus::Pending)->sum('weight_kg'),
                'reward' => (float) $myRecycling->where('status', RecyclingStatus::Verified)->sum('money_earned'),
                'dropoffs' => $myRecycling->count(),
            ],
        ];

        if ($user->role->canHandleReports()) {
            $data['reportQueue'] = Report::query()
                ->with('user:id,block_number,house_number')
                ->where('status', '!=', ReportStatus::Resolved)
                ->oldest()
                ->limit(6)
                ->get();
            $data['reportCounts'] = Report::query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        }

        if ($user->role->canVerifyRecycling()) {
            $data['verificationQueue'] = RecyclingRecord::query()
                ->with('user:id,block_number,house_number')
                ->where('status', RecyclingStatus::Pending)
                ->oldest()
                ->limit(6)
                ->get();
            $data['verifiedToday'] = RecyclingRecord::query()->verified()->whereDate('verified_at', today())->count();
        }

        return view('dashboard', $data);
    }
}
