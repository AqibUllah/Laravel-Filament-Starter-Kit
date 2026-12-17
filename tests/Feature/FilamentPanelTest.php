<?php

use App\Filament\Tenant\Widgets\TaskProgressChartWidget;
use App\Models\Admin;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Team;
use App\Models\User;

it('renders the admin panel login page', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('Sign in');
});

it('renders the admin panel dashboard for an authenticated admin', function () {
    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get('/admin')
        ->assertOk();
});

it('renders the tenant panel login page', function () {
    $this->get('/tenant/login')
        ->assertOk()
        ->assertSee('Sign in');
});

it('renders the tenant panel dashboard for a subscribed team member', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $user->teams()->attach($team->id);

    $plan = Plan::factory()->create();

    Subscription::factory()->create([
        'team_id' => $team->id,
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'canceled_at' => null,
        'ends_at' => null,
        'trial_ends_at' => null,
    ]);

    $this->actingAs($user)
        ->get("/tenant/{$team->id}")
        ->assertOk();
});

it('renders the tenant task dashboard with the progress chart widget', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create(['owner_id' => $user->id]);
    $user->teams()->attach($team->id);

    $plan = Plan::factory()->create();

    Subscription::factory()->create([
        'team_id' => $team->id,
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => 'active',
        'canceled_at' => null,
        'ends_at' => null,
        'trial_ends_at' => null,
    ]);

    $this->actingAs($user)
        ->get("/tenant/{$team->id}/task-dashboard")
        ->assertOk()
        ->assertSeeLivewire(TaskProgressChartWidget::class);
});
