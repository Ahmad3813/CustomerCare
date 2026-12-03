<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('stores a project with the selected status', function (string $status) {
    $adminRole = Role::create(['name' => 'admin']);
    $customerRole = Role::create(['name' => 'customer']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $customer = User::factory()->create();
    $customer->assignRole($customerRole);

    $response = $this
        ->actingAs($admin)
        ->post(route('projects.store'), [
            'name' => 'Status project',
            'user_ids' => [$customer->id],
            'descreption' => 'Project status test',
            'notes' => 'Internal project notes',
            'status' => $status,
        ]);

    $response
        ->assertRedirect(route('projects.index'))
        ->assertSessionHas('success', 'Project created successfully.');

    $this->assertDatabaseHas('projects', [
        'name' => 'Status project',
        'status' => $status,
        'notes' => 'Internal project notes',
    ]);

    $this
        ->actingAs($admin)
        ->get(route('projects.index'))
        ->assertOk()
        ->assertSee('Internal project notes');
})->with([
    'pending' => 'pending',
    'rejected' => 'rejected',
]);

it('rejects the removed on hold status', function () {
    $adminRole = Role::create(['name' => 'admin']);
    $customerRole = Role::create(['name' => 'customer']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $customer = User::factory()->create();
    $customer->assignRole($customerRole);

    $response = $this
        ->actingAs($admin)
        ->from(route('projects.create'))
        ->post(route('projects.store'), [
            'name' => 'Old status project',
            'user_ids' => [$customer->id],
            'status' => 'on_hold',
        ]);

    $response
        ->assertRedirect(route('projects.create'))
        ->assertSessionHasErrors('status');

    $this->assertDatabaseMissing('projects', [
        'name' => 'Old status project',
    ]);
});
