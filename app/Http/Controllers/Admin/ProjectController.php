<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()
            ->with('creator:id,name')
            ->withCount('deployments')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Projects/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:projects,code'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $project = new Project($validated);

        $project->creator()->associate($request->user());

        $project->status = 1;

        $project->save();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): Response
    {
        return Inertia::render('Admin/Projects/Form', [
            'project' => $project,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:projects,code,'.$project->id,
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }


public function toggleStatus(Project $project)
    {
        $newStatus = (int) $project->status === 1 ? 2 : 1;

        $project->update([
            'status' => $newStatus,
        ]);

        return back()->with(
            'success',
            'Project status updated successfully.'
        );
    }


    public function destroy(Project $project): RedirectResponse
    {
        if (
            $project->deployments()->exists() ||
            $project->environments()->exists()
        ) {
            return redirect()
                ->route('admin.projects.index')
                ->with('error', 'This project cannot be deleted because it has existing deployments or environments.');
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function show(Project $project): Response
    {
        $project->load([
            'environments',
        ]);

        $deployments = $project->deployments()
            ->with('creator:id,name')
            ->withCount([
                'files',
                'databaseChanges',
                'serverChanges',
            ])
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Admin/Projects/Show', [
            'project' => $project,
            'deployments' => $deployments,
            'stats' => [
                'total_deployments' => $project->deployments()->count(),
                'total_environments' => $project->environments()->count(),
            ],
        ]);
    }
}
