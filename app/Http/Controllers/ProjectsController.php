<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectLog;
use App\Models\Status;
use App\Exports\ProjectsExport;
use App\Imports\ProjectsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ProjectsController extends Controller
{
    public function index()
    {
        $projects = Project::withTrashed()
            ->orderByRaw('deleted_at IS NOT NULL')
            ->orderBy('created_at', 'desc')
            ->latest()->get();
        return view('project.index', compact('projects'));
    }

    public function create()
    {
        $statuses = Status::all();
        return view('project.create', compact('statuses'));
    }

    public function store(ProjectRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('projects', $filename, 'public');
            $data['attachment'] = $filePath;
        }

        if (is_string($data['meta'] ?? null)) {
            $lines = explode("\n", trim($data['meta']));
            $meta = [];

            foreach ($lines as $line) {
                if (str_contains($line, ':')) {
                    [$key, $value] = explode(':', $line, 2);
                    $meta[trim($key)] = trim($value);
                }
            }

            $data['meta'] = $meta;
        }
        //dd($data);

        Project::create($data);

        return redirect()->route('project.index')->with('success', 'Project created.');
    }
    public function show(Project $project)
    {
        return view('project.show', compact('project'));
    }


    public function edit(Project $project)
    {
        $statuses = Status::all();
        return view('project.edit', compact('project', 'statuses'));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $data = $request->validated();
        if ($request->hasFile('attachment')) {
            // Hapus file lama (jika ada)
            if ($project->attachment && \Storage::disk('public')->exists($project->attachment)) {
                \Storage::disk('public')->delete($project->attachment);
            }

            $file = $request->file('attachment');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('projects', $filename, 'public');
            $data['attachment'] = $filePath;
        }

        if (is_string($data['meta'] ?? null)) {
            if (is_string($data['meta']) && $this->isJson($data['meta'])) {
                $data['meta'] = json_decode($data['meta'], true);
            } else {
                $lines = explode("\n", trim($data['meta']));
                $meta = [];

                foreach ($lines as $line) {
                    if (str_contains($line, ':')) {
                        [$key, $value] = explode(':', $line, 2);
                        $meta[trim($key)] = trim($value);
                    }
                }

                $data['meta'] = $meta;
            }
        }

        $changes = [];
        foreach ($data as $key => $value) {
            $original = $project->{$key};

            if (is_array($value) || is_array($original)) {
                if (json_encode($value) !== json_encode($original)) {
                    $changes[$key] = [
                        'from' => $original,
                        'to' => $value,
                    ];
                }
            } else {
                if ($value != $original) {
                    $changes[$key] = [
                        'from' => $original,
                        'to' => $value,
                    ];
                }
            }
        }

        $project->update($data);
        
        if (!empty($changes)) {
            ProjectLog::create([
                'project_id' => $project->id,
                'user_id' => auth()->id(),
                'action' => 'update',
                'note' => $changes,
            ]);
        }

        return redirect()->route('project.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        ProjectLog::create([
            'project_id' => $project->id,
            'user_id' => auth()->id(),
            'action' => 'delete',
            'note' => ['deleted' => true],
        ]);

        $project->delete();
        return redirect()->route('project.index')->with('success', 'Project deleted.');
    }

    public function restore($id)
    {
        $project = Project::withTrashed()->findOrFail($id);

        $project->restore();

        ProjectLog::create([
            'project_id' => $project->id,
            'user_id' => auth()->id(),
            'action' => 'restore',
            'note' => ['restored' => true],
        ]);

        return redirect()->route('project.index')->with('success', 'Project berhasil direstore.');
    }

    public function exportForm()
    {
        $fields = \Schema::getColumnListing('projects');
        return view('project.export', compact('fields'));
    }

    public function export(Request $request)
    {
        $fields = $request->input('fields', []);
        return Excel::download(new ProjectsExport($fields), 'projects.xlsx');
    }

    public function importForm()
    {
        return view('project.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::queueImport(new ProjectsImport, $request->file('file'));

        return back()->with('success', 'Import sedang diproses di background.');
    }

    private function isJson($string): bool
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }
}
