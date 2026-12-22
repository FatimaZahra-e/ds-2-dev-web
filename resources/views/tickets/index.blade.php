@extends('layouts.app')

@section('title', 'Liste des demandes | HelpDesk Express')

@section('content')
    <h1>Liste des demandes</h1>
    <p class="page-intro">Consultez les demandes et leur état d’avancement.</p>

    @forelse ($tickets as $ticket)
        <article class="card ticket-card">
            <div class="ticket-heading">
                <h2 class="ticket-title">{{ $ticket->title }}</h2>
                <time class="date" datetime="{{ $ticket->created_at->toIso8601String() }}">{{ $ticket->created_at->format('d/m/Y à H:i') }}</time>
            </div>
            <div class="ticket-meta">
                <span class="meta-label">Priorité</span>
                <span class="badge">{{ ['low' => 'Faible', 'normal' => 'Normale', 'high' => 'Élevée'][$ticket->priority] ?? $ticket->priority }}</span>
                <span class="meta-label">Statut</span>
                <span class="badge badge-status">{{ ['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'][$ticket->status] ?? $ticket->status }}</span>
            </div>
            <a class="ticket-action" href="{{ route('tickets.show', $ticket) }}">Voir les détails</a>
        </article>
    @empty
        <p class="empty-state">Aucune demande pour le moment.</p>
    @endforelse
@endsection
