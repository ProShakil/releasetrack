<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['project_id', 'name', 'code', 'sort_order', 'status', 'description'])]

class Environment extends Model
{
    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function deploymentEnvironments()
    {
        return $this->hasMany(DeploymentEnvironment::class);
    }

    public function serverChanges()
    {
        return $this->hasMany(DeploymentServerChange::class);
    }
}

