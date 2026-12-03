<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('lists users without a joined date', function () {
    $adminRole = Role::create(['name' => 'admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    User::factory()->create([
        'name' => 'Legacy User',
        'created_at' => null,
        'updated_at' => null,
    ]);

    $response = $this
        ->actingAs($admin)
        ->get(route('users.index'));

    $response
        ->assertOk()
        ->assertSee('Legacy User')
        ->assertSee('—');
});
