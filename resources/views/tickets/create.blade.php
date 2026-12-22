@extends('layouts.app')

@section('title', 'Créer une demande | HelpDesk Express')

@section('content')
    <h1>Créer une demande</h1>
    <p class="page-intro">Décrivez votre besoin pour créer une nouvelle demande.</p>

    <form class="form-card" method="post" action="{{ route('tickets.store') }}">
        @csrf
        <label for="title">Titre</label>
        <input id="title" name="title" value="{{ old('title') }}" required maxlength="255" autocomplete="off">

        <label for="description">Description</label>
        <textarea id="description" name="description" required>{{ old('description') }}</textarea>

        <label for="priority">Priorité</label>
        <select id="priority" name="priority" required>
            <option value="low" @selected(old('priority') === 'low')>Faible</option>
            <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale</option>
            <option value="high" @selected(old('priority') === 'high')>Élevée</option>
        </select>

        <div class="actions">
            <button class="button" type="submit">Créer la demande</button>
            <a class="button button-secondary" href="{{ route('tickets.index') }}">Annuler</a>
        </div>
    </form>
@endsection
