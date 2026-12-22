<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;

class LogTicketCreated implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public int $ticketId) {}

    public function handle(): void
    {
        Ticket::findOrFail($this->ticketId)->activities()->create([
            'message' => 'La demande a été créée automatiquement.',
        ]);
    }
}
