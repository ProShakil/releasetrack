<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Deployment;
use App\Models\DeploymentFile;
use App\Models\DeploymentDatabaseChange;
use App\Models\DeploymentServerChange;
use App\Models\DeploymentEnvironment;
use App\Models\ActivityLog;
use App\Notifications\EnvironmentDeploymentFailed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DeploymentManagementController extends Controller
{
    /**
    * Store a file change for a deployment.
    */
    public function storeFile(Request $request, Deployment $deployment)
    {
        $this->authorize('update', $deployment);

        $validated = $request->validate([
            'file_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15'],
            'file_path' => ['required', 'string'],
            'change_type' => ['required', 'integer', 'in:1,2,3'],
            'description' => ['nullable', 'string'],
        ]);

        $deployment->files()->create($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'File change added successfully.');
    }

    /**
    * Update a file change.
    */
    public function updateFile(Request $request, Deployment $deployment, DeploymentFile $file)
    {
        $this->authorize('update', $deployment);

        abort_unless($file->deployment_id === $deployment->id, 404);

        $validated = $request->validate([
            'file_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15'],
            'file_path' => ['required', 'string'],
            'change_type' => ['required', 'integer', 'in:1,2,3'],
            'description' => ['nullable', 'string'],
        ]);

        $file->update($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'File change updated successfully.');
    }

    /**
    * Delete a file change.
    */
    public function destroyFile(Deployment $deployment, DeploymentFile $file)
    {
        $this->authorize('update', $deployment);

        abort_unless($file->deployment_id === $deployment->id, 404);

        $file->delete();

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'File change deleted successfully.');
    }

    // Database

    public function storeDatabaseChange(Request $request, Deployment $deployment)
    {
        $this->authorize('update', $deployment);

        $validated = $request->validate([
            'change_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10'],
            'table_name' => ['required', 'string', 'max:150'],
            'column_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]);

        $deployment->databaseChanges()->create($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Database change added successfully.');
    }

    public function updateDatabaseChange(
        Request $request,
        Deployment $deployment,
        DeploymentDatabaseChange $change
    ) {
        $this->authorize('update', $deployment);

        abort_unless($change->deployment_id === $deployment->id, 404);

        $validated = $request->validate([
            'change_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10'],
            'table_name' => ['required', 'string', 'max:150'],
            'column_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]);

        $change->update($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Database change updated successfully.');
    }

    public function destroyDatabaseChange(
        Deployment $deployment,
        DeploymentDatabaseChange $change
    ) {
        $this->authorize('update', $deployment);

        abort_unless($change->deployment_id === $deployment->id, 404);

        $change->delete();

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Database change deleted successfully.');
    }

    // ServerChange

    public function storeServerChange(Request $request, Deployment $deployment)
    {
        $this->authorize('update', $deployment);

        $validated = $request->validate([
            'environment_id' => [
                'nullable',
                'integer',
                Rule::exists('deployment_environments', 'environment_id')
                    ->where('deployment_id', $deployment->id),
            ],
            'change_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10'],
            'description' => ['required', 'string'],
        ]);

        $deployment->serverChanges()->create($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Server change added successfully.');
    }

    public function updateServerChange(
        Request $request,
        Deployment $deployment,
        DeploymentServerChange $change
    ) {
        $this->authorize('update', $deployment);

        abort_unless($change->deployment_id === $deployment->id, 404);

        $validated = $request->validate([
            'environment_id' => [
                'nullable',
                'integer',
                Rule::exists('deployment_environments', 'environment_id')
                    ->where('deployment_id', $deployment->id),
            ],
            'change_type' => ['required', 'integer', 'in:1,2,3,4,5,6,7,8,9,10'],
            'description' => ['required', 'string'],
        ]);

        $change->update($validated);

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Server change updated successfully.');
    }

    public function destroyServerChange(
        Deployment $deployment,
        DeploymentServerChange $change
    ) {
        $this->authorize('update', $deployment);

        abort_unless($change->deployment_id === $deployment->id, 404);

        $change->delete();

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Server change deleted successfully.');
    }

    // Environment Change

    private const STATUS_LABELS = [1 => 'Pending', 2 => 'In Progress', 3 => 'Completed', 4 => 'Failed'];

    public function updateEnvironmentStatus(
        Request $request,
        Deployment $deployment,
        DeploymentEnvironment $deploymentEnvironment
    ) {
        $this->authorize('deploy', $deployment);

        abort_unless(
            $deploymentEnvironment->deployment_id === $deployment->id,
            404
        );

        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:1,2,3,4'],
            'remarks' => ['nullable', 'string'],
        ]);

        $newStatus = (int) $validated['status'];
        $deploymentEnvironment->load('environment:id,name,sort_order');

        // Enforce promotion order: a later environment can only be started/completed
        // after every earlier environment has been completed.
        if (in_array($newStatus, [2, 3], true)) {
            $blocking = $deployment->deploymentEnvironments()
                ->with('environment:id,name,sort_order')
                ->where('id', '!=', $deploymentEnvironment->id)
                ->get()
                ->filter(function ($other) use ($deploymentEnvironment) {
                    $a = [$other->environment?->sort_order ?? 0, $other->environment_id];
                    $b = [$deploymentEnvironment->environment?->sort_order ?? 0, $deploymentEnvironment->environment_id];

                    return $a < $b && (int) $other->status !== 3;
                })
                ->first();

            if ($blocking) {
                return back()->with(
                    'error',
                    "Complete {$blocking->environment->name} before moving this deployment to {$deploymentEnvironment->environment->name}."
                );
            }
        }

        DB::transaction(function () use ($deploymentEnvironment, $validated, $newStatus, $deployment) {
            $deploymentEnvironment->update([
                'status' => $newStatus,
                'remarks' => $validated['remarks'] ?? null,
                'deployed_by' => auth()->id(),
                'deployed_at' => now(),
            ]);

            $deployment->syncStatus();

            ActivityLog::record(
                $deployment,
                'environment_status',
                sprintf(
                    '%s marked as %s.',
                    $deploymentEnvironment->environment->name,
                    self::STATUS_LABELS[$newStatus]
                )
            );
        });

        if ($newStatus === 4) {
            $deployment->creator?->notify(
                new EnvironmentDeploymentFailed($deployment, $deploymentEnvironment)
            );
        }

        return redirect()
            ->route('user.deployments.show', $deployment)
            ->with('success', 'Environment status updated successfully.');
    }
}