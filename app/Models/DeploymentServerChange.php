<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['deployment_id', 'environment_id', 'change_type', 'description'])]


class DeploymentServerChange extends Model
{
    protected function casts(): array
    {
        return [
            'change_type' => 'integer',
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
}
