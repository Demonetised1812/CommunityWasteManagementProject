<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Turns an uploaded image into the attributes stored on a photo model.
 */
class PhotoUpload
{
    /**
     * @return array{mime_type: string, data: string}
     */
    public static function attributes(UploadedFile $file): array
    {
        return [
            'mime_type' => $file->getMimeType() ?? 'image/jpeg',
            'data' => base64_encode($file->getContent()),
        ];
    }
}
