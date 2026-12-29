<?php

use App\Models\Deployment;
use App\Models\DeploymentEnvironment;
use App\Models\Environment;
use App\Models\Project;
use App\Models\User;
use App\Notifications\EnvironmentDeploymentFailed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

function makeProject(User $admin): array
{
    $project = Project::create([
        'name' => 'Demo', 'code' => 'demo', 'status' => 1, 'created_by' => $admin->id,
    ]);

    $envs = collect([['Local', 'local', 1], ['UAT', 'uat', 2], ['Production', 'prod', 3]])
        ->map(fn ($e) => Environment::create([
            'project_id' => $project->id, 'name' => $e[0], 'code' => $e[1], 'sort_order' => $e[2], 'status' => 1,
        ]));

    return [$project, $envs];
}

function makeDeployment(Project $project, User $owner): Deployment
{
    test()->actingAs($owner)->post(route('user.deployments.store'), [
        'project_id' => $project->id,
        'title' => 'Add reports',
        'change_type' => 'feature',
        'priority' => 2,
    ]);

    return Deployment::latest('id')->first();
}

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $this->owner = User::factory()->create(['role' => User::ROLE_USER]);
    $this->other = User::factory()->create(['role' => User::ROLE_USER]);
    [$this->project, $this->envs] = makeProject($this->admin);
    $this->project->members()->sync([$this->owner->id, $this->other->id]);
});

it('creates a deployment with a unique number and one stage per active environment', function () {
    $this->actingAs($this->owner)->post(route('user.deployments.store'), [
        'project_id' => $this->project->id,
        'title' => 'First',
        'change_type' => 'feature',
        'priority' => 2,
    ])->assertRedirect();

    $deployment = Deployment::firstOrFail();
    expect($deployment->deployment_no)->toBe('DEP-'.str_pad((string) $deployment->id, 5, '0', STR_PAD_LEFT))
        ->and($deployment->deploymentEnvironments)->toHaveCount(3)
        ->and($deployment->activityLogs)->toHaveCount(1);
});

it('blocks other users from editing or deleting a deployment they do not own', function () {
    $deployment = makeDeployment($this->project, $this->owner);

    $this->actingAs($this->other)
        ->put(route('user.deployments.update', $deployment), [
            'title' => 'Hacked', 'change_type' => 'feature', 'priority' => 1,
        ])->assertForbidden();

    $this->actingAs($this->other)->delete(route('user.deployments.destroy', $deployment))->assertForbidden();

    $this->actingAs($this->other)
        ->post(route('user.deployments.files.store', $deployment), [
            'file_type' => 1, 'file_path' => 'app/X.php', 'change_type' => 1,
        ])->assertForbidden();

    $this->actingAs($this->owner)->delete(route('user.deployments.destroy', $deployment))->assertRedirect();
    expect(Deployment::count())->toBe(0)->and(Deployment::withTrashed()->count())->toBe(1);
});

it('keeps admins out of user routes and users out of admin routes', function () {
    $this->actingAs($this->admin)->get(route('user.deployments.index'))->assertForbidden();
    $this->actingAs($this->owner)->get(route('admin.users.index'))->assertForbidden();
});

it('enforces environment order and derives the overall status', function () {
    $deployment = makeDeployment($this->project, $this->owner);
    $stage = fn ($i) => DeploymentEnvironment::where('deployment_id', $deployment->id)
        ->where('environment_id', $this->envs[$i]->id)->first();
    $set = fn ($i, $status) => $this->actingAs($this->owner)->patch(
        route('user.deployments.environments.update-status', [$deployment, $stage($i)]),
        ['status' => $status]
    );

    // UAT cannot be completed before Local.
    $set(1, 3)->assertSessionHas('error');
    expect($stage(1)->status)->toBe(1);

    $set(0, 3);
    expect($deployment->fresh()->status)->toBe(2);

    $set(1, 3);
    expect($deployment->fresh()->status)->toBe(3);

    $set(2, 3);
    expect($deployment->fresh()->status)->toBe(4);
});

it('notifies the creator when an environment fails', function () {
    Notification::fake();
    $deployment = makeDeployment($this->project, $this->owner);
    $stage = DeploymentEnvironment::where('deployment_id', $deployment->id)->first();

    $this->actingAs($this->other)->patch(
        route('user.deployments.environments.update-status', [$deployment, $stage]),
        ['status' => 4, 'remarks' => 'boom']
    );

    Notification::assertSentTo($this->owner, EnvironmentDeploymentFailed::class);
});

it('filters the deployment list server side', function () {
    makeDeployment($this->project, $this->owner);

    $this->actingAs($this->owner)
        ->get(route('user.deployments.index', ['q' => 'nomatch']))
        ->assertInertia(fn ($page) => $page->has('deployments.data', 0));

    $this->actingAs($this->owner)
        ->get(route('user.deployments.index', ['q' => 'reports']))
        ->assertInertia(fn ($page) => $page->has('deployments.data', 1));
});
it('renders both dashboards and the print view', function () {
    $deployment = makeDeployment($this->project, $this->owner);

    $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($this->owner)->get(route('user.dashboard'))->assertOk();
    $this->actingAs($this->owner)->get(route('user.deployments.print', $deployment))->assertOk()->assertSee('DEP-');
});

it('hides projects and deployments from users who are not assigned', function () {
    $outsider = User::factory()->create(['role' => User::ROLE_USER]);
    $deployment = makeDeployment($this->project, $this->owner);

    $this->actingAs($outsider)->get(route('user.deployments.show', $deployment))->assertForbidden();
    $this->actingAs($outsider)->get(route('user.deployments.print', $deployment))->assertForbidden();
    $this->actingAs($outsider)->get(route('user.deployments.edit', $deployment))->assertForbidden();

    $this->actingAs($outsider)->get(route('user.deployments.index'))
        ->assertInertia(fn ($page) => $page->has('deployments.data', 0)->has('projects', 0));

    $this->actingAs($outsider)->get(route('user.deployments.create'))
        ->assertInertia(fn ($page) => $page->has('projects', 0));

    $this->actingAs($outsider)->post(route('user.deployments.store'), [
        'project_id' => $this->project->id, 'title' => 'x', 'change_type' => 'feature', 'priority' => 1,
    ])->assertSessionHasErrors('project_id');

    $this->actingAs($outsider)->patch(
        route('user.deployments.environments.update-status', [$deployment, $deployment->deploymentEnvironments()->first()]),
        ['status' => 2]
    )->assertForbidden();
});

it('lets an admin assign project access from the project access page', function () {
    $this->actingAs($this->admin)->get(route('admin.project-access.index'))->assertOk();

    $this->actingAs($this->admin)
        ->put(route('admin.project-access.update', $this->project), ['member_ids' => [$this->owner->id]])
        ->assertRedirect();

    expect($this->project->members()->pluck('users.id')->all())->toBe([$this->owner->id]);

    $this->actingAs($this->owner)->get(route('admin.project-access.index'))->assertForbidden();
});

it('lets an admin create and edit users', function () {
    $this->actingAs($this->admin)->post(route('admin.users.store'), [
        'name' => 'New Dev', 'email' => 'dev@example.com', 'role' => User::ROLE_USER,
        'password' => 'Str0ng-Passw0rd!', 'password_confirmation' => 'Str0ng-Passw0rd!',
    ])->assertRedirect(route('admin.users.index'));

    $new = User::where('email', 'dev@example.com')->firstOrFail();
    expect($new->is_active)->toBeTrue()->and($new->role)->toBe(User::ROLE_USER);

    $this->actingAs($this->admin)->put(route('admin.users.update', $new), [
        'name' => 'Renamed', 'email' => 'dev@example.com', 'role' => User::ROLE_ADMIN,
    ])->assertRedirect();

    expect($new->fresh()->name)->toBe('Renamed')->and($new->fresh()->role)->toBe(User::ROLE_ADMIN);
});

it('deactivated users cannot log in and are logged out of live sessions', function () {
    $this->post(route('logout'));
    $user = User::factory()->create(['role' => User::ROLE_USER, 'is_active' => false, 'password' => 'secret-pass-123']);

    $this->post(route('login'), ['email' => $user->email, 'password' => 'secret-pass-123'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $live = User::factory()->create(['role' => User::ROLE_USER]);
    $this->actingAs($live)->get(route('user.dashboard'))->assertOk();
    $live->update(['is_active' => false]);
    $this->actingAs($live->fresh())->get(route('user.dashboard'))->assertRedirect(route('login'));
});

it('lets an admin deactivate and delete users but protects themselves and users with history', function () {
    $this->actingAs($this->admin)->patch(route('admin.users.toggle-status', $this->other))->assertSessionHas('success');
    expect($this->other->fresh()->is_active)->toBeFalse();

    $this->actingAs($this->admin)->patch(route('admin.users.toggle-status', $this->admin))->assertSessionHas('error');
    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin))->assertSessionHas('error');

    makeDeployment($this->project, $this->owner);
    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->owner))->assertSessionHas('error');
    expect(User::find($this->owner->id))->not->toBeNull();

    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $this->other))->assertRedirect();
    expect(User::find($this->other->id))->toBeNull();
});