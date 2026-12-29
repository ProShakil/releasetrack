<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['project_id', 'deployment_no', 'title', 'module', 'change_type', 'priority', 'description', 'scheduled_at', 'rollback_notes', 'status', 'created_by'])]


class Deployment extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'status' => 'integer',
            'scheduled_at' => 'datetime:Y-m-d\TH:i',
        ];
    }

    /**
     * Derive the overall status from the ordered environment lifecycle:
     * 1 Open, 2 Local Completed, 3 UAT Completed, 4 Production Completed.
     */
    public function syncStatus(): void
    {
        $stages = $this->deploymentEnvironments()
            ->with('environment:id,sort_order')
            ->get()
            ->sortBy(fn ($de) => [$de->environment?->sort_order ?? 0, $de->environment_id])
            ->values();

        $leading = 0;
        foreach ($stages as $stage) {
            if ((int) $stage->status !== 3) {
                break;
            }
            $leading++;
        }

        $status = match (true) {
            $stages->isNotEmpty() && $leading === $stages->count() => 4,
            $leading >= 2 => 3,
            $leading === 1 => 2,
            default => 1,
        };

        if ($this->status !== $status) {
            $this->update(['status' => $status]);
        }
    }

    /** Limit a query to deployments in projects the given user may access. */
    public function scopeVisibleTo($query, User $user)
    {
        return $user->isAdmin() ? $query : $query->whereIn('project_id', $user->accessibleProjectIds());
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function files()
    {
        return $this->hasMany(DeploymentFile::class);
    }

    public function databaseChanges()
    {
        return $this->hasMany(DeploymentDatabaseChange::class);
    }

    public function serverChanges()
    {
        return $this->hasMany(DeploymentServerChange::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function deploymentEnvironments()
    {
        return $this->hasMany(DeploymentEnvironment::class);
    }
}


