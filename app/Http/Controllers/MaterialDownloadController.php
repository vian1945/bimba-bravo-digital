<?php

namespace App\Http\Controllers;

use App\Models\LearningMaterial;
use App\Models\Student;
use Illuminate\Http\Request;

class MaterialDownloadController extends Controller
{
    protected function materialPath(Request $request, LearningMaterial $material): string
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            abort_unless($user->role === 'parent' && $material->is_published, 403);
            $students = Student::where('parent_id', $user->id)->where('program_id', $material->program_id)->where('status', 'active');
            if ($material->class_id) {
                $students->where('class_id', $material->class_id);
            }
            abort_unless($students->exists(), 403);
        }
        abort_unless(preg_match('/\Amodul-\d{2}\.zip\z/', (string) $material->file_path), 404);
        $path = storage_path('app/private/'.$material->file_path);
        abort_unless(is_file($path), 404);

        return $path;
    }

    public function __invoke(Request $request, LearningMaterial $material)
    {
        return response()->download($this->materialPath($request, $material), $material->slug.'.zip', [
            'Content-Type' => 'application/zip',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
