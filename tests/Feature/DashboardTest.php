<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('shows only users with the customer role in the customers total', function () {
    $adminRole = Role::create(['name' => 'admin']);
    $customerRole = Role::create(['name' => 'customer']);
    $employeeRole = Role::create(['name' => 'employee']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);
    $firstCustomer = User::factory()->create();
    $firstCustomer->assignRole($customerRole);
    $secondCustomer = User::factory()->create();
    $secondCustomer->assignRole($customerRole);
    $employee = User::factory()->create();
    $employee->assignRole($employeeRole);
    Ticket::factory()->count(3)->create();

    $response = $this
        ->actingAs($admin)
        ->get(route('dashboard'));

    $response
        ->assertOk()
        ->assertViewHas('totalCustomers', 2)
        ->assertViewHas('totalTickets', 3)
        ->assertSee('Customers')
        ->assertSee('registered customers')
        ->assertSee('Tickets')
        ->assertSee('all tickets');
});
