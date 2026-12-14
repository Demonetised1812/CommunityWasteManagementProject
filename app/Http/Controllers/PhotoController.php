<?php

namespace App\Http\Controllers;

use App\Models\RecyclingPhoto;
use App\Models\ReportPhoto;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Serves privately stored photos only to the person who uploaded them and to staff.
 */
class PhotoController extends Controller
{
    public function report(ReportPhoto $photo): StreamedResponse
    {
        $this->authorize('view', $photo->report);

        return $this->stream($photo->photo_path);
    }

    public function recycling(RecyclingPhoto $photo): StreamedResponse
    {
        $this->authorize('view', $photo->recyclingRecord);

        return $this->stream($photo->photo_path);
    }

    private function stream(string $path): StreamedResponse
    {
        $disk = Storage::disk(config('wastewise.uploads.disk'));

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: ['Cache-Control' => 'private, max-age=3600']);
    }
}
