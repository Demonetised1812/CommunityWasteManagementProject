<?php

namespace App\Http\Controllers;

use App\Models\RecyclingPhoto;
use App\Models\ReportPhoto;
use Illuminate\Http\Response;

/**
 * Serves photos only to the person who uploaded them and to staff.
 *
 * There are no public photo URLs: every request goes through the same
 * policy that decides who can see the report or drop-off.
 */
class PhotoController extends Controller
{
    public function report(ReportPhoto $photo): Response
    {
        $this->authorize('view', $photo->report);

        return $this->image($photo->mime_type, $photo->data);
    }

    public function recycling(RecyclingPhoto $photo): Response
    {
        $this->authorize('view', $photo->recyclingRecord);

        return $this->image($photo->mime_type, $photo->data);
    }

    private function image(string $mimeType, ?string $base64): Response
    {
        abort_if($base64 === null, 404);

        return response(base64_decode($base64), 200, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}
