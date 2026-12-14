<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuideItemRequest;
use App\Models\GuideItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuideItemController extends Controller
{
    public function index(): View
    {
        $this->authorize('manage', GuideItem::class);

        return view('admin.guide-items.index', [
            'items' => GuideItem::query()->orderBy('material')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('manage', GuideItem::class);

        return view('admin.guide-items.form', ['item' => new GuideItem(['accepted' => true])]);
    }

    public function store(GuideItemRequest $request): RedirectResponse
    {
        $item = GuideItem::create($request->validated());

        return redirect()->route('admin.guide-items.index')->with('status', __('Added “:name” to the guide.', ['name' => $item->name]));
    }

    public function edit(GuideItem $guideItem): View
    {
        $this->authorize('manage', GuideItem::class);

        return view('admin.guide-items.form', ['item' => $guideItem]);
    }

    public function update(GuideItemRequest $request, GuideItem $guideItem): RedirectResponse
    {
        $guideItem->update($request->validated());

        return redirect()->route('admin.guide-items.index')->with('status', __('Updated “:name”.', ['name' => $guideItem->name]));
    }

    public function destroy(GuideItem $guideItem): RedirectResponse
    {
        $this->authorize('manage', GuideItem::class);

        $guideItem->delete();

        return redirect()->route('admin.guide-items.index')->with('status', __('Removed “:name”.', ['name' => $guideItem->name]));
    }
}
