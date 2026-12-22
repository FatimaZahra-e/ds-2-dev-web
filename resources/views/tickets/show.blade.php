@extends('layouts.app')

@section('title', 'Détail de la demande | HelpDesk Express')

@section('content')
    <a class="back-link" href="{{ route('tickets.index') }}">← Retour à la liste</a>

    <article class="card detail-card">
        <h1>Détail de la demande</h1>
        <h2>{{ $ticket->title }}</h2>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Priorité</span>
                <span class="badge">{{ ['low' => 'Faible', 'normal' => 'Normale', 'high' => 'Élevée'][$ticket->priority] ?? $ticket->priority }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Statut</span>
                <span class="badge badge-status">{{ ['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'][$ticket->status] ?? $ticket->status }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Date de création</span>
                <time datetime="{{ $ticket->created_at->toIso8601String() }}">{{ $ticket->created_at->format('d/m/Y à H:i') }}</time>
            </div>
        </div>

        <section class="section">
            <h2>Description</h2>
            <p class="description">{{ $ticket->description }}</p>
        </section>

        <section class="section">
            <h2>Modifier le statut</h2>
            <form method="post" action="{{ route('tickets.status.update', $ticket) }}">
                @csrf
                @method('PATCH')
                <label for="status">Nouveau statut</label>
                <select id="status" name="status" required>
                    <option value="new" @selected(old('status', $ticket->status) === 'new')>Nouveau</option>
                    <option value="in_progress" @selected(old('status', $ticket->status) === 'in_progress')>En cours</option>
                    <option value="resolved" @selected(old('status', $ticket->status) === 'resolved')>Résolu</option>
                </select>
                <div class="actions">
                    <button class="button" type="submit">Mettre à jour le statut</button>
                </div>
            </form>
        </section>

        <section class="section">
            <h2>Historique des activités</h2>
            @forelse ($ticket->activities as $activity)
                <div class="activity">
                    {{ $activity->message }}
                    <time class="activity-date" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->format('d/m/Y à H:i') }}</time>
                </div>
            @empty
                <p class="muted">Aucune activité enregistrée pour le moment.</p>
            @endforelse
        </section>
    </article>
@endsection
