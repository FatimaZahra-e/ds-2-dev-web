@extends('layouts.app')

@section('title', 'Tickets | HelpDesk Express')

@section('content')
    <h1>Tickets</h1>
    @forelse ($tickets as $ticket)
        <article class="ticket">
            <div class="row"><h2><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></h2><span>{{ $ticket->created_at->format('d/m/Y H:i') }}</span></div>
            <p>Priorité : {{ $ticket->priority }} · Statut : {{ str_replace('_', ' ', $ticket->status) }}</p>
        </article>
    @empty
        <p>Aucun ticket pour le moment.</p>
    @endforelse
@endsection
