<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningMaterialController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutorProfile;
        $materials = LearningMaterial::where('tutor_id', $tutor->id)->with('program')->latest()->paginate(15);

        return view('tutor.materials.index', compact('materials'));
    }

    public function create()
    {
        $tutor = auth()->user()->tutorProfile;
        $programs = Program::where('is_active', true)->get();
        $classes = $tutor->classes;

        return view('tutor.materials.create', compact('programs', 'classes'));
    }

    public function store(Request $request)
    {
        $tutor = auth()->user()->tutorProfile;

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'category' => 'required|in:modul,lembar_kerja,video,panduan',
            'description' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240',
            'external_link' => 'nullable|url|max:255',
        ]);

        $validated['tutor_id'] = $tutor->id;
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);
        $validated['is_published'] = true;

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/materials', $fileName);
            $validated['file_path'] = 'storage/materials/'.$fileName;
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        LearningMaterial::create($validated);

        return redirect()->route('tutor.materials.index')->with('success', 'Materi bimbingan berhasil diunggah.');
    }

    public function destroy($id)
    {
        $tutor = auth()->user()->tutorProfile;
        $material = LearningMaterial::where('id', $id)->where('tutor_id', $tutor->id)->firstOrFail();
        $material->delete();

        return redirect()->route('tutor.materials.index')->with('success', 'Materi berhasil dihapus.');
    }
}
