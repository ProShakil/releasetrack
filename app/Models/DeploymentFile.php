<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['deployment_id', 'file_type', 'file_path', 'change_type', 'description'])]


class DeploymentFile extends Model
{
    protected function casts(): array
    {
        return [
            'file_type' => 'integer',
            'change_type' => 'integer',
        ];
    }

    public function deployment()
    {
        return $this->belongsTo(Deployment::class);
    }
}
