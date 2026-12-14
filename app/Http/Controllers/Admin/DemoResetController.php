<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\DemoDataset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * "Reset demo" for management: deletes every report, drop-off and account
 * created during the demo and restores the three demo accounts.
 * Only available while demo mode is on.
 */
class DemoResetController extends Controller
{
    public function __invoke(Request $request, DemoDataset $dataset): RedirectResponse
    {
        abort_unless(config('wastewise.demo_mode'), 404);

        $dataset->reset();

        // The reset deletes every session, so finish signing this user out cleanly.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', __('Demo reset. Everything is cleared and the demo accounts are back.'));
    }
}
