<?php

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

function salesCompanyPayload(): array
{
    return [
        'uuid' => '550e8400-e29b-41d4-a716-446655440010',
        'name' => 'Example company',
    ];
}

it('links new and existing customers to one project by uuid', function () {
    $existing = User::factory()->create(['uuid' => '550e8400-e29b-41d4-a716-446655440000']);
    $password = $existing->password;

    $response = $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Shared project', 'description' => 'Description', 'type' => 'Service'],
        'users' => [
            ['uuid' => $existing->uuid, 'name' => $existing->name, 'email' => $existing->email, 'phone' => '0790000001'],
            ['uuid' => '550e8400-e29b-41d4-a716-446655440001', 'name' => 'New customer', 'email' => 'new@example.com', 'phone' => '0790000002'],
        ],
    ]);

    $response->assertCreated()->assertJsonCount(2, 'data.customers');
    $this->assertDatabaseCount('users', 2);
    $this->assertDatabaseCount('projects', 1);
    $this->assertDatabaseCount('project_user', 2);
    $this->assertDatabaseCount('company_user', 2);
    $companyId = Company::where('uuid', salesCompanyPayload()['uuid'])->firstOrFail()->id;
    $this->assertDatabaseHas('projects', [
        'id' => $response->json('data.project.id'),
        'company_id' => $companyId,
        'type' => 'Service',
    ]);
    foreach (User::all() as $customer) {
        expect($customer->hasRole('customer'))->toBeTrue();
        $this->assertDatabaseHas('project_user', ['project_id' => $response->json('data.project.id'), 'user_id' => $customer->id]);
        $this->assertDatabaseHas('company_user', ['company_id' => $companyId, 'user_id' => $customer->id]);
    }
    expect($existing->fresh()->password)->toBe($password);
    expect(Hash::check('0790000002', User::where('email', 'new@example.com')->firstOrFail()->password))->toBeTrue();
});

it('rejects empty customer lists', function () {
    $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Project', 'description' => 'Description'],
        'users' => [],
    ])->assertUnprocessable()->assertJsonValidationErrors('users');
    $this->assertDatabaseCount('projects', 0);
});

it('rolls back all customers when a later customer email conflicts', function () {
    User::factory()->create(['uuid' => '550e8400-e29b-41d4-a716-446655440005', 'email' => 'existing@example.com']);

    $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Project', 'description' => 'Description'],
        'users' => [
            ['uuid' => '550e8400-e29b-41d4-a716-446655440000', 'name' => 'New', 'email' => 'new@example.com', 'phone' => '0790000001'],
            ['uuid' => '550e8400-e29b-41d4-a716-446655440001', 'name' => 'Existing', 'email' => 'existing@example.com', 'phone' => '0790000002'],
        ],
    ])->assertUnprocessable()->assertJsonValidationErrors('users.1.email');

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('projects', 0);
    $this->assertDatabaseCount('project_user', 0);
    $this->assertDatabaseCount('company_user', 0);
    $this->assertDatabaseCount('companies', 0);
    $this->assertDatabaseCount('model_has_roles', 0);
});

it('rejects missing or invalid customer uuids', function (?string $uuid) {
    $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Project', 'description' => 'Description'],
        'users' => [['uuid' => $uuid, 'name' => 'Customer', 'email' => 'customer@example.com', 'phone' => '0790000001']],
    ])->assertUnprocessable()->assertJsonValidationErrors('users.0.uuid');

    $this->assertDatabaseCount('users', 0);
    $this->assertDatabaseCount('projects', 0);
})->with([null, 'invalid-uuid']);

it('rejects a new uuid using an existing customer email', function () {
    User::factory()->create(['uuid' => '550e8400-e29b-41d4-a716-446655440005', 'email' => 'customer@example.com']);

    $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Project', 'description' => 'Description'],
        'users' => [['uuid' => '550e8400-e29b-41d4-a716-446655440001', 'name' => 'Customer', 'email' => 'customer@example.com', 'phone' => '0790000001']],
    ])->assertUnprocessable()->assertJsonValidationErrors('users.0.email');

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('projects', 0);
});

it('returns 422 when required sales fields are missing', function () {
    $response = $this->postJson('/api/sales', []);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'company.uuid',
            'company.name',
            'project.name',
            'project.description',
            'users',
        ]);
});

it('returns 422 when sales fields exceed their maximum lengths', function () {
    $response = $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => [
            'name' => str_repeat('a', 256),
            'description' => str_repeat('a', 256),
            'notes' => str_repeat('a', 1001),
        ],
        'users' => [[
            'name' => str_repeat('a', 256),
            'email' => 'customer@example.com',
            'phone' => str_repeat('1', 21),
        ]],
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'project.name',
            'project.description',
            'project.notes',
            'users.0.name',
            'users.0.phone',
        ]);
});

it('returns 422 when the customer email is invalid', function () {
    $response = $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => [
            'name' => 'Customer care',
            'description' => 'Customer care project',
        ],
        'users' => [[
            'name' => 'Customer',
            'email' => 'invalid-email',
            'phone' => '0790000001',
        ]],
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors('users.0.email');
});

it('adds another project to the existing customer when the uuid is repeated', function () {
    Role::create(['name' => 'customer']);

    $firstResponse = $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => [
            'name' => 'First project',
            'description' => 'First project description',
            'type' => 'Service',
        ],
        'users' => [[
            'name' => 'Same Customer',
            'uuid' => '550e8400-e29b-41d4-a716-446655440000',
            'email' => 'customer@example.com',
            'phone' => '0790000001',
        ]],
    ]);

    $secondResponse = $this->postJson('/api/sales', [
        'company' => salesCompanyPayload(),
        'project' => [
            'name' => 'Second project',
            'description' => 'Second project description',
            'type' => 'Service',
        ],
        'users' => [[
            'name' => 'Same Customer',
            'uuid' => '550e8400-e29b-41d4-a716-446655440000',
            'email' => 'customer@example.com',
            'phone' => '0790000001',
        ]],
    ]);

    $firstResponse
        ->assertCreated()
        ->assertJsonPath('status', true)
        ->assertJsonPath('data.customer.email', 'customer@example.com');

    $secondResponse
        ->assertCreated()
        ->assertJsonPath('status', true)
        ->assertJsonPath('data.project.name', 'Second project')
        ->assertJsonPath('data.customer.email', 'customer@example.com');

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('projects', 2);
    $this->assertDatabaseHas('users', [
        'email' => 'customer@example.com',
        'phone' => '0790000001',
    ]);
    $customerId = $firstResponse->json('data.customer.id');
    $customer = User::query()->findOrFail($customerId);

    expect($secondResponse->json('data.customer.id'))->toBe($customerId);
    expect(Hash::check('0790000001', $customer->password))->toBeTrue();
    expect($customer->hasRole('customer'))->toBeTrue();

    $this->assertDatabaseHas('projects', [
        'name' => 'First project',
        'user_id' => $customerId,
    ]);
    $this->assertDatabaseHas('projects', [
        'name' => 'Second project',
        'user_id' => $customerId,
    ]);
    $this->assertDatabaseHas('project_user', [
        'project_id' => $firstResponse->json('data.project.id'),
        'user_id' => $customerId,
    ]);
    $this->assertDatabaseHas('project_user', [
        'project_id' => $secondResponse->json('data.project.id'),
        'user_id' => $customerId,
    ]);
});

it('returns the existing project when Sales repeats the same contract', function () {
    $payload = [
        'source_contract_uuid' => '550e8400-e29b-41d4-a716-446655440011',
        'company' => salesCompanyPayload(),
        'project' => ['name' => 'Project', 'description' => 'Description'],
        'users' => [[
            'uuid' => '550e8400-e29b-41d4-a716-446655440000',
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'phone' => '0790000001',
        ]],
    ];
    $projectId = $this->postJson('/api/sales', $payload)->assertCreated()->json('data.project.id');

    $this->postJson('/api/sales', $payload)
        ->assertCreated()
        ->assertJsonPath('data.project.id', $projectId)
        ->assertJsonMissingPath('data.customers');

    $this->assertDatabaseCount('projects', 1);
    $this->assertDatabaseCount('company_user', 1);
    $this->assertDatabaseCount('project_user', 1);
});
