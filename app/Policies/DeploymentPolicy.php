<?php

namespace App\Policies;

use App\Models\Deployment;
use App\Models\User;

class DeploymentPolicy
{
    /** Users can only see deployments of projects they are assigned to. */
    public function view(User $user, Deployment $deployment): bool
    {
        return $user->canAccessProject($deployment->project_id);
    }

    /** Only the creator (or an admin) may modify a deployment and its change records. */
    public function update(User $user, Deployment $deployment): bool
    {
        return $user->isAdmin()
            || ($deployment->created_by === $user->id && $this->view($user, $deployment));
    }

    public function delete(User $user, Deployment $deployment): bool
    {
        return $this->update($user, $deployment);
    }

    /** Any assigned team member may move a deployment through environments. */
    public function deploy(User $user, Deployment $deployment): bool
    {
        return $this->view($user, $deployment);
    }
}