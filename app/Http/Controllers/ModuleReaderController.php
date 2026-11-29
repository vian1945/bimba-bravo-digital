<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use ZipArchive;

class ModuleReaderController extends MaterialDownloadController
{
    private function open(Request $request, LearningMaterial $material): array
    {
        $zip = new ZipArchive;
        abort_unless($zip->open($this->materialPath($request, $material)) === true, 404);
        $pages = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $stat = $zip->statIndex($i);
            if (is_string($name) && preg_match('/\Ahalaman-\d{3}\.png\z/', $name) && $stat['size'] <= 10 * 1024 * 1024) {
                $pages[] = $name;
            }
        }
        sort($pages, SORT_NATURAL);
        if (! $pages) {
            $zip->close();
            abort(404, 'Modul belum memiliki halaman yang dapat dibaca.');
        }
        return [$zip, $pages];
    }

    public function show(Request $request, LearningMaterial $material)
    {
        $validated = $request->validate(['page' => 'nullable|integer|min:1']);
        [$zip, $pages] = $this->open($request, $material);
        $zip->close();
        $page = (int) ($validated['page'] ?? 1);
        $total = count($pages);
        abort_if($page > $total, 404);
        return response()->view('parent.materials.read', compact('material', 'page', 'total'))->header('Cache-Control', 'private, no-store');
    }

    public function image(Request $request, LearningMaterial $material, int $page)
    {
        [$zip, $pages] = $this->open($request, $material);
        try {
            abort_unless($page >= 1 && $page <= count($pages), 404);
            $bytes = $zip->getFromName($pages[$page - 1]);
            abort_unless(is_string($bytes) && str_starts_with($bytes, "\x89PNG\r\n\x1a\n"), 404);
            return response($bytes)->withHeaders([
                'Content-Type' => 'image/png', 'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } finally {
            $zip->close();
        }
    }
}
