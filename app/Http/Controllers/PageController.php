<?php

namespace App\Http\Controllers;

use App\Services\ImpactSummary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Public landing page; signed-in users go straight to their dashboard.
     */
    public function home(Request $request, ImpactSummary $impact): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('dashboard');
        }

        return view('landing', ['impact' => $impact->build()]);
    }
}
