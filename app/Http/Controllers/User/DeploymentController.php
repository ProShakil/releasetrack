<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeploymentRequest;
use App\Models\ActivityLog;
use App\Models\Deployment;
use App\Models\DeploymentEnvironment;
use App\Models\Environment;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Throwable;

class DeploymentController extends Controller
{
    private const RELATIONS_FOR_SHOW = [
        'project:id,name,code',
        'creator:id,name',
        'files',
        'databaseChanges',
        'serverChanges.environment:id,name,code',
        'deploymentEnvironments.environment:id,name,code,sort_order',
        'deploymentEnvironments.deployedBy:id,name',
        'activityLogs.user:id,name',
    ];

    public function index()
    {
        $filters = request()->only(['q', 'project_id', 'status', 'priority', 'from', 'to']);

        $user = request()->user();
        $projectIds = $user->accessibleProjectIds();

        $deployments = Deployment::visibleTo($user)->with([
            'project:id,name,code',
            'creator:id,name',
            'deploymentEnvironments:id,deployment_id,environment_id,status',
            'deploymentEnvironments.environment:id,name,code,sort_order',
        ])
            ->when($filters['q'] ?? null, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('deployment_no', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%")
                        ->orWhere('module', 'like', "%{$q}%")
                        ->orWhere('change_type', 'like', "%{$q}%");
                });
            })
            ->when($filters['project_id'] ?? null, fn ($query, $v) => $query->where('project_id', $v))
            ->when($filters['status'] ?? null, fn ($query, $v) => $query->where('status', $v))
            ->when($filters['priority'] ?? null, fn ($query, $v) => $query->where('priority', $v))
            ->when($filters['from'] ?? null, fn ($query, $v) => $query->whereDate('created_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($query, $v) => $query->whereDate('created_at', '<=', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Deployment::visibleTo($user)->count(),
            'this_month' => Deployment::visibleTo($user)->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return Inertia::render('User/Deployments/Index', [
            'deployments' => $deployments,
            'stats' => $stats,
            'filters' => (object) $filters,
            'projects' => Project::whereIn('id', $projectIds)->orderBy('name')->get(['id', 'name', 'code']),
            'canEditIds' => $deployments->getCollection()
                ->filter(fn ($d) => request()->user()->can('update', $d))
                ->pluck('id')
                ->values(),
        ]);
    }

    public function create()
    {
        $projects = Project::where('status', 1)
            ->whereIn('id', request()->user()->accessibleProjectIds())
            ->select('id', 'name', 'code')
            ->orderBy('name')
            ->get();

        return Inertia::render('User/Deployments/Form', [
            'projects' => $projects,
        ]);
    }

    public function store(DeploymentRequest $request)
    {
        $validated = $request->validated();

        try {
            $deployment = DB::transaction(function () use ($validated) {
                $deployment = new Deployment($validated);
                // Collision-free placeholder; replaced with the id-based number below.
                $deployment->deployment_no = 'TEMP-'.Str::upper(Str::random(20));
                $deployment->status = 1;
                $deployment->created_by = auth()->id();
                $deployment->save();

                $deployment->deployment_no = 'DEP-'.str_pad((string) $deployment->id, 5, '0', STR_PAD_LEFT);
                $deployment->save();

                Environment::where('project_id', $deployment->project_id)
                    ->where('status', 1)
                    ->get()
                    ->each(fn ($environment) => DeploymentEnvironment::create([
                        'deployment_id' => $deployment->id,
                        'environment_id' => $environment->id,
                        'status' => 1,
                    ]));

                ActivityLog::record($deployment, 'created', "Deployment {$deployment->deployment_no} created.");

                return $deployment;
            });
        } catch (Throwable $e) {
            report($e);
            Log::error('Failed to create deployment', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Failed to create deployment. Please try again.');
        }

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Deployment created successfully.');
    }

    public function edit(Deployment $deployment)
    {
        $this->authorize('update', $deployment);

        $deployment->load('project:id,name,code');

        return Inertia::render('User/Deployments/Form', [
            'deployment' => $deployment,
        ]);
    }

    public function update(DeploymentRequest $request, Deployment $deployment)
    {
        $this->authorize('update', $deployment);

        $deployment->update($request->safe()->except('project_id'));

        ActivityLog::record($deployment, 'updated', 'Deployment details updated.');

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Deployment updated successfully.');
    }

    public function show(Deployment $deployment)
    {
        $this->authorize('view', $deployment);

        $deployment->load(self::RELATIONS_FOR_SHOW);

        return Inertia::render('User/Deployments/Show', [
            'deployment' => $deployment,
            'can' => [
                'update' => request()->user()->can('update', $deployment),
            ],
        ]);
    }

    /** Printable release checklist. */
    public function print(Deployment $deployment)
    {
        $this->authorize('view', $deployment);

        $deployment->load(self::RELATIONS_FOR_SHOW);

        return view('deployments.print', ['deployment' => $deployment]);
    }

    public function destroy(Deployment $deployment)
    {
        $this->authorize('delete', $deployment);

        $deployment->delete(); // soft delete

        return redirect()
            ->route('user.deployments.index')
            ->with('success', 'Deployment deleted successfully.');
    }
}
