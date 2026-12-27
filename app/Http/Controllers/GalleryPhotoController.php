<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryPhotoController extends Controller
{
    public function __invoke(Request $request, Gallery $gallery)
    {
        abort_unless($gallery->is_published || ($request->user()?->role === 'admin' && $request->user()->is_active), 404);
        abort_unless(preg_match('/\Agalleries\/[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)\z/', (string) $gallery->image_path), 404);
        abort_unless(Storage::disk('public')->exists($gallery->image_path), 404);
        return response()->file(Storage::disk('public')->path($gallery->image_path), [
            'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
        ]);
    }
}
