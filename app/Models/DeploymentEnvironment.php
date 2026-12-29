<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['deployment_id', 'environment_id', 'status', 'deployed_by', 'deployed_at', 'remarks'])]

class DeploymentEnvironment extends Model
{
    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'deployed_at' => 'datetime',
        ];
    }

    public function deployment()
    {
        return $this->belongsTo(Deployment::class);
    }

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }

    public function deployedBy()
    {
        return $this->belongsTo(User::class, 'deployed_by');
    }
}
