<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Deployment;
use App\Models\DeploymentEnvironment;
use App\Models\Project;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function admin()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'active_projects' => Project::where('status', 1)->count(),
                'users' => User::count(),
                'deployments' => Deployment::count(),
                'failed' => $this->failedCount(),
            ],
            'byStatus' => $this->byStatus(),
            'recentActivity' => $this->recentActivity(),
        ]);
    }

    public function user()
    {
        $user = auth()->user();
        $userId = $user->id;

        $pending = Deployment::visibleTo($user)->with('project:id,name,code')
            ->where('status', '<', 4)
            ->orderByDesc('priority')
            ->latest()
            ->limit(8)
            ->get(['id', 'project_id', 'deployment_no', 'title', 'priority', 'status', 'scheduled_at']);

        return Inertia::render('User/Dashboard', [
            'stats' => [
                'mine' => Deployment::visibleTo($user)->where('created_by', $userId)->count(),
                'open' => Deployment::visibleTo($user)->where('status', '<', 4)->count(),
                'completed' => Deployment::visibleTo($user)->where('status', 4)->count(),
                'failed' => $this->failedCount($user),
            ],
            'byStatus' => $this->byStatus($user),
            'pending' => $pending,
            'failedDeployments' => Deployment::visibleTo($user)->with('project:id,name,code')
                ->whereHas('deploymentEnvironments', fn ($q) => $q->where('status', 4))
                ->latest()
                ->limit(5)
                ->get(['id', 'project_id', 'deployment_no', 'title']),
            'recentActivity' => $this->recentActivity($user),
        ]);
    }

    private function failedCount(?User $user = null): int
    {
        return DeploymentEnvironment::where('status', 4)
            ->whereHas('deployment', fn ($q) => $user ? $q->visibleTo($user) : $q)
            ->distinct('deployment_id')
            ->count('deployment_id');
    }

    private function byStatus(?User $user = null): array
    {
        $query = Deployment::query();
        if ($user) {
            $query->visibleTo($user);
        }

        $counts = $query->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return collect([1 => 'Open', 2 => 'Local Completed', 3 => 'UAT Completed', 4 => 'Production Completed'])
            ->map(fn ($label, $status) => ['status' => $status, 'label' => $label, 'total' => (int) ($counts[$status] ?? 0)])
            ->values()
            ->all();
    }

    private function recentActivity(?User $user = null)
    {
        return ActivityLog::with(['user:id,name', 'deployment:id,deployment_no'])
            ->whereHas('deployment', fn ($q) => $user ? $q->visibleTo($user) : $q)
            ->latest()
            ->limit(10)
            ->get();
    }
}