<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('stores customer reply attachments and restricts their downloads', function () {
    Storage::fake('local');
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));
    $ticket = Ticket::factory()->create(['status' => 'open']);
    $ticket->project->users()->attach($customer);

    $this->actingAs($customer)->post(route('tickets.replies.store', $ticket), [
        'descreption' => 'See attachment',
        'attachments' => [UploadedFile::fake()->create('notes.txt', 1, 'text/plain')],
    ])->assertRedirect(route('customer.tickets.show', $ticket));

    $reply = $ticket->retickets()->firstOrFail();
    Storage::disk('local')->assertExists($reply->attachments[0]['path']);
    $this->get(route('replies.attachments.download', [$reply->id, 0]))->assertOk()->assertDownload('notes.txt');
    $this->actingAs(User::factory()->create())->get(route('replies.attachments.download', [$reply->id, 0]))->assertForbidden();
});

it('allows an unassigned admin to create a reply', function () {
    $admin = User::factory()->create();
    $admin->assignRole(Role::create(['name' => 'admin']));
    $ticket = Ticket::factory()->create(['status' => 'open']);

    $this->actingAs($admin)->post(route('retickets.store'), [
        'ticket_id' => $ticket->id,
        'user_id' => $admin->id,
        'descreption' => 'All done.',
    ])->assertRedirect(route('retickets.index'));

    $this->assertDatabaseHas('retickets', ['ticket_id' => $ticket->id, 'user_id' => $admin->id, 'descreption' => 'All done.']);
    $this->get(route('retickets.index'))->assertOk()->assertSee('All done.');
});

it('rejects admin replies to closed tickets', function () {
    $admin = User::factory()->create();
    $admin->assignRole(Role::create(['name' => 'admin']));
    $ticket = Ticket::factory()->create(['status' => 'closed']);

    $this->actingAs($admin)->post(route('retickets.store'), [
        'ticket_id' => $ticket->id,
        'user_id' => $admin->id,
        'descreption' => 'All done.',
    ])->assertForbidden();

    $this->assertDatabaseCount('retickets', 0);
});

it('keeps the administrative reply endpoint restricted to admins', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::create(['name' => 'customer']));
    $ticket = Ticket::factory()->create();
    $ticket->project->users()->attach($customer);

    $this->actingAs($customer)->post(route('retickets.store'), [
        'ticket_id' => $ticket->id,
        'user_id' => $customer->id,
        'descreption' => 'Reply',
    ])->assertForbidden();

    $this->assertDatabaseCount('retickets', 0);
});
