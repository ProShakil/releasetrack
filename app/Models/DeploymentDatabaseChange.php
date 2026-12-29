<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['deployment_id', 'change_type', 'table_name', 'column_name', 'description'])]


class DeploymentDatabaseChange extends Model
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
}
