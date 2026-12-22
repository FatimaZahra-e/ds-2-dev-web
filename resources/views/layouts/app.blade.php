<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HelpDesk Express')</title>
    <style>
        body { max-width: 900px; margin: 2rem auto; padding: 0 1rem; font: 16px/1.5 system-ui, sans-serif; color: #202938; }
        header, .row { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        a { color: #155eef; } main { margin-top: 2rem; }
        .ticket { border: 1px solid #d8dee8; border-radius: 8px; padding: 1rem; margin: 1rem 0; }
        label { display: block; font-weight: 600; margin: 1rem 0 .35rem; }
        input, textarea, select { width: 100%; box-sizing: border-box; padding: .65rem; border: 1px solid #aab4c2; border-radius: 5px; font: inherit; }
        button { margin-top: 1rem; padding: .65rem 1rem; border: 0; border-radius: 5px; background: #155eef; color: white; font: inherit; cursor: pointer; }
        .notice { padding: .8rem; background: #e9f7ef; border-radius: 5px; }
        .errors { color: #b42318; }
        .muted { color: #667085; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('tickets.index') }}"><strong>HelpDesk Express</strong></a>
        <a href="{{ route('tickets.create') }}">Créer un ticket</a>
    </header>
    <main>
        @if (session('success')) <p class="notice">{{ session('success') }}</p> @endif
        @if ($errors->any())
            <div class="errors" role="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
