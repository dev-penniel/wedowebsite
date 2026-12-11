<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class MediaService
{
    public function store(UploadedFile $file, ?int $userId = null, ?string $alt = null): Media
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'upload';
        $path = $file->storeAs(
            'media/'.now()->format('Y/m'),
            $filename.'-'.Str::lower(Str::random(6)).'.'.$extension,
            'public'
        );

        [$width, $height] = $this->dimensions(Storage::disk('public')->path($path), $file);

        return Media::create([
            'user_id' => $userId,
            'disk' => 'public',
            'path' => $path,
            'filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize() ?: 0,
            'width' => $width,
            'height' => $height,
            'alt' => $alt ?: $filename,
            'title' => $filename,
        ]);
    }

    public function delete(Media $media): void
    {
        try {
            Storage::disk($media->disk)->delete($media->path);
        } catch (Throwable) {
            // Ignore missing files so the database record can still be removed.
        }

        $media->delete();
    }

    /**
     * @return array{0:?int,1:?int}
     */
    protected function dimensions(string $absolutePath, UploadedFile $file): array
    {
        if (! str_starts_with((string) $file->getClientMimeType(), 'image/')) {
            return [null, null];
        }

        try {
            $size = @getimagesize($absolutePath);
        } catch (Throwable) {
            $size = false;
        }

        return $size ? [(int) $size[0], (int) $size[1]] : [null, null];
    }
}
