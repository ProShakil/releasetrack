<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProjectAccessController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::withCount('members')->orderBy('name')->get(['id', 'name', 'code', 'status']);
        $selected = $projects->firstWhere('id', (int) $request->input('project')) ?? $projects->first();

        return Inertia::render('Admin/ProjectAccess/Index', [
            'projects' => $projects,
            'selectedId' => $selected?->id,
            'users' => User::where('role', User::ROLE_USER)->orderBy('name')->get(['id', 'name', 'email', 'is_active']),
            'memberIds' => $selected ? $selected->members()->pluck('users.id') : [],
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', User::ROLE_USER)],
        ]);

        $project->members()->sync($validated['member_ids'] ?? []);

        return back()->with('success', "Access updated for {$project->name}.");
    }
}