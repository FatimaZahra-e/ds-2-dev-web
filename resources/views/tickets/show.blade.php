@extends('layouts.app')

@section('title', $ticket->title.' | HelpDesk Express')

@section('content')
    <p><a href="{{ route('tickets.index') }}">← Retour à la liste</a></p>
    <h1>{{ $ticket->title }}</h1>
    <p class="muted">Créé le {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
    <p><strong>Statut :</strong> {{ str_replace('_', ' ', $ticket->status) }}</p>
    <h2>Description</h2>
    <p>{{ $ticket->description }}</p>

    <h2>Modifier le statut</h2>
    <form method="post" action="{{ route('tickets.status.update', $ticket) }}">
        @csrf
        @method('PATCH')
        <label for="status">Statut</label>
        <select id="status" name="status" required>
            <option value="new" @selected(old('status', $ticket->status) === 'new')>new</option>
            <option value="in_progress" @selected(old('status', $ticket->status) === 'in_progress')>in progress</option>
            <option value="resolved" @selected(old('status', $ticket->status) === 'resolved')>resolved</option>
        </select>
        <button type="submit">Mettre à jour</button>
    </form>

    <h2>Activités</h2>
    @forelse ($ticket->activities as $activity)
        <p class="ticket">{{ $activity->message }} <span class="muted">— {{ $activity->created_at->format('d/m/Y H:i') }}</span></p>
    @empty
        <p class="muted">Aucune activité enregistrée.</p>
    @endforelse
@endsection
