<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Environment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class EnvironmentController extends Controller
{
    /**
     * Display environments for a project.
     */
    public function index(Project $project)
    {
        $environments = $project->environments()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => $project->environments()->count(),
            'active' => $project->environments()->where('status', 1)->count(),
            'inactive' => $project->environments()->where('status', 2)->count(),
        ];

        return Inertia::render('Admin/Environments/Index', [
            'project' => $project,
            'environments' => $environments,
            'stats' => $stats,
        ]);
    }
    /**
     * Show environment creation form.
     */
    public function create(Project $project)
    {
        return Inertia::render('Admin/Environments/Form', [
            'project' => $project,
            'environment' => null,
        ]);
    }

    /**
     * Store a new environment.
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('environments', 'code')
                    ->where('project_id', $project->id),
            ],

            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],

            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['sort_order'] ??= ((int) $project->environments()->max('sort_order')) + 1;

        $project->environments()->create($validated);

        return redirect()
            ->route('admin.projects.environments.index', $project->id)
            ->with('success', 'Environment created successfully.');
    }

    /**
     * Show environment edit form.
     */
    public function edit(Project $project, Environment $environment)
    {
        $environment = $project->environments()->findOrFail($environment->id);
        return Inertia::render('Admin/Environments/Form', [
            'project' => $project,
            'environment' => $environment,
        ]);
    }

    /**
     * Update an existing environment.
     */
    public function update(
        Request $request,
        Project $project,
        Environment $environment
    ) {
        $environment = $project->environments()
            ->findOrFail($environment->id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('environments', 'code')
                    ->where('project_id', $project->id)
                    ->ignore($environment->id),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['sort_order'] ??= $environment->sort_order;

        $environment->update($validated);

        return redirect()
            ->route('admin.projects.environments.index', $project->id)
            ->with('success', 'Environment updated successfully.');
    }

    /**
     * ToggleStatus an environment.
     */
    public function toggleStatus(Project $project, Environment $environment)
    {
        $environment = $project->environments()
            ->findOrFail($environment->id);

        $newStatus = (int) $environment->status === 1 ? 2 : 1;

        $environment->update([
            'status' => $newStatus,
        ]);

        return back()->with(
            'success',
            'Environment status updated successfully.'
        );
    }
    /**
     * Delete an environment.
     */
    
    public function destroy(Project $project, Environment $environment)
    {
        $environment = $project->environments()
            ->findOrFail($environment->id);

        $hasDeploymentHistory = $environment->deploymentEnvironments()->exists()
            || $environment->serverChanges()->exists();

        if ($hasDeploymentHistory) {
            return back()->with(
                'error',
                'This environment cannot be deleted because it has deployment history.'
            );
        }

        $environment->delete();

        return back()->with(
            'success',
            'Environment deleted successfully.'
        );
    }

}
