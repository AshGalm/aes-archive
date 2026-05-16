<?php

namespace App\Http\Controllers;

use App\Models\ProjectImage;
use App\Models\ProjectRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectRecordController extends Controller
{
    public function index(): View
    {
        return view('projects.index', [
            'projects' => ProjectRecord::withCount('images')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('projects.create', [
            'project' => new ProjectRecord(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        unset($data['images']);
        $project = ProjectRecord::create($data);
        $this->storeImages($request, $project);

        return redirect()->route('projects.show', $project)->with('status', 'تمت إضافة بيانات المشروع بنجاح.');
    }

    public function show(ProjectRecord $project): View
    {
        return view('projects.show', [
            'project' => $project->load('images'),
        ]);
    }

    public function edit(ProjectRecord $project): View
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, ProjectRecord $project): RedirectResponse
    {
        $data = $this->validatedData($request, $project);
        unset($data['images']);
        $project->update($data);
        $this->storeImages($request, $project);

        return redirect()->route('projects.show', $project)->with('status', 'تم تعديل بيانات المشروع بنجاح.');
    }

    public function destroy(ProjectRecord $project): RedirectResponse
    {
        $project->load('images');
        $paths = $project->images->pluck('file_path');
        $project->delete();

        foreach ($paths as $path) {
            File::delete($path);
        }

        $folder = $this->projectFolder($project);
        if (File::isDirectory($folder) && count(File::files($folder)) === 0) {
            File::deleteDirectory($folder);
        }

        return redirect()->route('projects.index')->with('status', 'تم حذف بيانات المشروع.');
    }

    public function image(ProjectRecord $project, ProjectImage $image): BinaryFileResponse
    {
        abort_unless($image->project_record_id === $project->id && File::exists($image->file_path), 404);

        return response()->file($image->file_path);
    }

    private function validatedData(Request $request, ?ProjectRecord $project = null): array
    {
        $id = $project?->id ?? 'NULL';

        return $request->validate([
            'serial_number' => ['required', 'string', 'max:255', 'unique:project_records,serial_number,'.$id],
            'project_name' => ['required', 'string', 'max:255'],
            'receiving_entity' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'value' => ['required', 'numeric', 'min:0'],
            'details' => ['nullable', 'string'],
            'programmer_notes' => ['nullable', 'string'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    private function storeImages(Request $request, ProjectRecord $project): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $folder = $this->projectFolder($project);
        File::ensureDirectoryExists($folder);

        foreach ($request->file('images') as $file) {
            if (! $file->isValid()) {
                continue;
            }

            $name = uniqid('img_', true).'.'.$file->getClientOriginalExtension();
            $file->move($folder, $name);

            $project->images()->create([
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $folder.DIRECTORY_SEPARATOR.$name,
            ]);
        }
    }

    private function projectFolder(ProjectRecord $project): string
    {
        $safeName = preg_replace('/[^\pL\pN\-_ ]/u', '', $project->project_name) ?: 'project';
        $safeName = trim((string) $safeName) ?: 'project';

        return 'C:'.DIRECTORY_SEPARATOR.'Aes-archive'.DIRECTORY_SEPARATOR.$safeName.'-'.$project->id;
    }
}
