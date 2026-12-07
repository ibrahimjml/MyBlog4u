<?php

namespace App\Http\Controllers;

use App\Helpers\DeleteFile;
use App\Http\Requests\App\DeleteEditorImageRequest;
use App\Http\Requests\App\UploadEditorImageRequest;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TinyMCEController extends Controller
{
    use ImageUploadTrait;

    public function uploadImage(UploadEditorImageRequest $request)
    {
        try {
            $path = $this->uploadEditorImage(
                $request->file('tiny-image'),
                $request->integer('width'),
                $request->integer('height'),
            );
        } catch (\Throwable $e) {
            Log::error('TinyMCE image upload failed: '.$e->getMessage());

            return response()->json([
                'error' => 'Unable to process the uploaded image.',
            ], 422);
        }

        return response()->json([
            'location' => Storage::disk(media_driver())->url($path),
        ]);
    }

    public function deleteImage(DeleteEditorImageRequest $request)
    {
        if (! DeleteFile::deleteEditorImage($request->validated('image'))) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        return response()->json(['message' => 'Image deleted']);
    }
}
