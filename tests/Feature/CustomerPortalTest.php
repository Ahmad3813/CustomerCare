<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('shows dashboard projects and tickets navigation to customers', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));

    $this->actingAs($customer)->get(route('customer.tickets.index'))
        ->assertOk()
        ->assertSee('data-tooltip="My Tickets"', false)
        ->assertSee('data-tooltip="Dashboard"', false)
        ->assertSee('data-tooltip="My Projects"', false)
        ->assertDontSee('data-tooltip="Users"', false)
        ->assertDontSee('data-tooltip="Role"', false);
});

it('offers only assigned projects when creating a ticket', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));
    $assigned = Project::factory()->create();
    $assigned->users()->attach($customer);
    Project::factory()->create();

    $this->actingAs($customer)->get(route('customer.tickets.create'))
        ->assertOk()
        ->assertViewHas('projects', fn ($projects): bool => $projects->modelKeys() === [$assigned->id]);
});

it('allows tickets only for assigned projects', function (bool $assigned) {
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));
    $project = Project::factory()->create();
    if ($assigned) {
        $project->users()->attach($customer);
    }

    $response = $this->actingAs($customer)->post(route('customer.tickets.store'), [
        'project_id' => $project->id,
        'description' => 'Please fix the login page.',
    ]);

    if ($assigned) {
        $response->assertRedirect(route('customer.tickets.index'));
        $this->assertDatabaseHas('tickets', ['project_id' => $project->id, 'description' => 'Please fix the login page.', 'status' => 'open']);
    } else {
        $response->assertNotFound();
        $this->assertDatabaseCount('tickets', 0);
    }
})->with([true, false]);

it('redirects customers to their dashboard after login', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));

    $this->post(route('login.post'), ['email' => $customer->email, 'password' => 'password'])
        ->assertRedirect(route('customer.dashboard'));
    $this->assertAuthenticatedAs($customer);
});
