<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BimbaClass;
use App\Models\LearningMaterial;
use App\Models\Program;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningMaterialController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningMaterial::with(['program', 'bimbaClass', 'tutor.user']);

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $materials = $query->latest()->paginate(15)->withQueryString();
        $programs = Program::where('is_active', true)->get();

        return view('admin.materials.index', compact('materials', 'programs'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.materials.create', compact('programs', 'classes', 'tutors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'tutor_id' => 'required|exists:tutors,id',
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'category' => 'required|in:modul,lembar_kerja,video,panduan',
            'description' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240',
            'external_link' => 'nullable|url|max:255',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);
        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/materials', $fileName);
            $validated['file_path'] = 'storage/materials/'.$fileName;
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        LearningMaterial::create($validated);

        return redirect()->route('admin.materials.index')->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $material = LearningMaterial::findOrFail($id);
        $programs = Program::where('is_active', true)->get();
        $classes = BimbaClass::where('is_active', true)->get();
        $tutors = Tutor::where('is_active', true)->with('user')->get();

        return view('admin.materials.edit', compact('material', 'programs', 'classes', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $material = LearningMaterial::findOrFail($id);

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'class_id' => 'nullable|exists:classes,id',
            'tutor_id' => 'required|exists:tutors,id',
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:100',
            'category' => 'required|in:modul,lembar_kerja,video,panduan',
            'description' => 'nullable|string',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240',
            'external_link' => 'nullable|url|max:255',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time().'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/materials', $fileName);
            $validated['file_path'] = 'storage/materials/'.$fileName;
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        $material->update($validated);

        return redirect()->route('admin.materials.index')->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $material = LearningMaterial::findOrFail($id);
        $material->delete();

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil dihapus.');
    }
}
