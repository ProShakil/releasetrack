<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['deployment_id', 'user_id', 'action', 'description'])]
class ActivityLog extends Model
{
    public function deployment()
    {
        return $this->belongsTo(Deployment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(Deployment $deployment, string $action, string $description): self
    {
        return static::create([
            'deployment_id' => $deployment->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
        ]);
    }
}
