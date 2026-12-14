<?php

namespace App\Http\Controllers;

use App\Services\ImpactSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ImpactController extends Controller
{
    /**
     * Public, anonymous impact board for Demo Day.
     */
    public function __invoke(Request $request, ImpactSummary $impact): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return view('impact', [
            'impact' => $impact->build(
                isset($validated['from']) ? Carbon::parse($validated['from']) : null,
                isset($validated['to']) ? Carbon::parse($validated['to']) : null,
            ),
        ]);
    }
}
