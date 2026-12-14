<?php

namespace App\Http\Controllers;

use App\Models\GuideItem;
use App\Services\RecyclingGuideMatcher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecyclingGuideController extends Controller
{
    /**
     * "Can I recycle this?" — match a description with AI, and always offer the browsable list.
     */
    public function __invoke(Request $request, RecyclingGuideMatcher $matcher): View
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:120']]);
        $query = trim((string) ($validated['q'] ?? ''));

        return view('recycling.guide', [
            'query' => $query,
            'result' => $query !== '' ? $matcher->match($query) : null,
            'items' => GuideItem::query()->orderByDesc('accepted')->orderBy('material')->orderBy('name')->get()->groupBy('material_label'),
            'aiConfigured' => $matcher->aiIsConfigured(),
        ]);
    }
}
