<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoDataset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoResetController extends Controller
{
    /**
     * Restore the starting demo dataset. Everyone, including the caller, is signed out.
     */
    public function __invoke(Request $request, DemoDataset $dataset): RedirectResponse
    {
        abort_unless(config('wastewise.demo_mode'), 404);

        Auth::logout();
        $dataset->reset();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Demo data restored. Pick a demo account to start again.');
    }
}
