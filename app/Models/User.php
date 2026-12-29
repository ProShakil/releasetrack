<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public const ROLE_ADMIN = 1;
    public const ROLE_USER = 2;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    public function deployments()
    {
        return $this->hasMany(Deployment::class, 'created_by');
    }

    public function deployedEnvironments()
    {
        return $this->hasMany(DeploymentEnvironment::class, 'deployed_by');
    }

    public function assignedProjects()
    {
        return $this->belongsToMany(Project::class)->withTimestamps();
    }

    /** Admins see every project; standard users only the projects they are assigned to. */
    public function accessibleProjectIds(): array
    {
        return $this->isAdmin()
            ? Project::pluck('id')->all()
            : $this->assignedProjects()->pluck('projects.id')->all();
    }

    public function canAccessProject(int $projectId): bool
    {
        return $this->isAdmin() || $this->assignedProjects()->where('projects.id', $projectId)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }
}
