<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'code', 'description', 'status','created_by'])]

class Project extends Model
{
    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function environments()
    {
        return $this->hasMany(Environment::class);
    }

    public function deployments()
    {
        return $this->hasMany(Deployment::class);
    }
}
