<?php

use App\Models\Plan;
use App\Models\PlanFeature;

it('renders the redesigned home page with the tenant dashboard hero', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('multi-tenant', false)
        ->assertSee('tenant-dashboard.png')
        ->assertSee('tenant-dashboard-light.png');
});

it('lists active plans and their features on the home page', function () {
    $plan = Plan::factory()->create([
        'name' => 'Starter Plan',
        'price' => 0,
        'interval' => 'month',
        'is_active' => true,
        'is_featured' => true,
        'trial_days' => 14,
    ]);

    PlanFeature::factory()->create([
        'plan_id' => $plan->id,
        'name' => 'Projects',
        'value' => '10',
        'sort_order' => 1,
    ]);

    Plan::factory()->create([
        'name' => 'Hidden Plan',
        'is_active' => false,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Starter Plan')
        ->assertSee('Most popular')
        ->assertSee('14-day free trial included')
        ->assertSee('Projects')
        ->assertDontSee('Hidden Plan');
});
