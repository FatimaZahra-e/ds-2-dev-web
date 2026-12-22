<?php

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

it('lists tickets and displays ticket details', function () {
    $ticket = Ticket::create([
        'title' => 'Accès indisponible',
        'description' => 'Impossible de se connecter.',
        'priority' => 'high',
        'status' => 'new',
    ]);

    $this->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Accès indisponible')
        ->assertSee('high')
        ->assertSee('new');

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Impossible de se connecter.');
});

it('validates ticket creation and dispatches activity logging', function () {
    Queue::fake();

    $this->from(route('tickets.create'))
        ->post(route('tickets.store'), ['title' => '', 'description' => '', 'priority' => 'urgent'])
        ->assertRedirect(route('tickets.create'))
        ->assertSessionHasErrors(['title', 'description', 'priority']);

    $this->post(route('tickets.store'), [
        'title' => 'Imprimante en panne',
        'description' => 'Le service ne répond plus.',
        'priority' => 'normal',
    ])->assertRedirect();

    $ticket = Ticket::firstOrFail();
    expect($ticket->status)->toBe('new');
    Queue::assertPushed(LogTicketCreated::class, fn (LogTicketCreated $job) => $job->ticketId === $ticket->id);
    expect($ticket->activities)->toHaveCount(0);

    (new LogTicketCreated($ticket->id))->handle();

    expect($ticket->activities()->first()->message)->toBe('La demande a été créée automatiquement.');
    expect($ticket->activities()->first()->ticket->is($ticket))->toBeTrue();
});

it('updates ticket status and rejects unsupported values', function () {
    $ticket = Ticket::create([
        'title' => 'Poste lent',
        'description' => 'Le poste est lent.',
        'priority' => 'low',
        'status' => 'new',
    ]);

    $this->patch(route('tickets.status.update', $ticket), ['status' => 'in_progress'])
        ->assertRedirect(route('tickets.show', $ticket));
    expect($ticket->fresh()->status)->toBe('in_progress');

    $this->patch(route('tickets.status.update', $ticket), ['status' => 'closed'])
        ->assertSessionHasErrors('status');
});
