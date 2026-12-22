@extends('layouts.app')

@section('title', 'Créer un ticket | HelpDesk Express')

@section('content')
    <h1>Créer un ticket</h1>
    <form method="post" action="{{ route('tickets.store') }}">
        @csrf
        <label for="title">Titre</label>
        <input id="title" name="title" value="{{ old('title') }}" required maxlength="255">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
        <label for="priority">Priorité</label>
        <select id="priority" name="priority" required>
            <option value="low" @selected(old('priority') === 'low')>low</option>
            <option value="normal" @selected(old('priority', 'normal') === 'normal')>normal</option>
            <option value="high" @selected(old('priority') === 'high')>high</option>
        </select>
        <button type="submit">Créer le ticket</button>
    </form>
@endsection
