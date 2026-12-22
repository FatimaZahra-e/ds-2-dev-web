<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'HelpDesk Express')</title>
    <style>
        :root {
            color-scheme: light;
            --rose: #a84d70;
            --rose-dark: #853653;
            --rose-soft: #f6e7ed;
            --rose-pale: #fcf5f7;
            --paper: #fffdfc;
            --ink: #352832;
            --muted: #766b73;
            --line: #eadde3;
            --success: #286446;
            --success-bg: #edf7f1;
            --error: #9b303d;
            --error-bg: #fff1f2;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(180deg, var(--rose-pale), var(--paper) 340px);
            color: var(--ink);
            font: 16px/1.6 ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        a { color: var(--rose-dark); text-decoration-thickness: 1px; text-underline-offset: 3px; }
        a:hover { color: var(--rose); }
        .site-header {
            border-bottom: 1px solid var(--line);
            background: rgb(255 253 252 / 90%);
        }
        .nav, main { width: min(100% - 2rem, 920px); margin-inline: auto; }
        .nav { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .brand { color: var(--ink); font-family: Georgia, "Times New Roman", serif; font-size: 1.3rem; font-weight: 700; text-decoration: none; letter-spacing: .01em; }
        .nav-link { font-size: .95rem; font-weight: 600; text-decoration: none; }
        main { padding-block: 3rem 4rem; }
        h1, h2, p { margin-top: 0; }
        h1, h2 { color: #422e3b; font-family: Georgia, "Times New Roman", serif; line-height: 1.25; }
        h1 { margin-bottom: .55rem; font-size: clamp(1.9rem, 5vw, 2.55rem); }
        h2 { font-size: 1.35rem; }
        .page-intro { margin-bottom: 2rem; color: var(--muted); }
        .card, .form-card, .alert { border: 1px solid var(--line); border-radius: 12px; background: var(--paper); box-shadow: 0 8px 24px rgb(76 42 59 / 4%); }
        .ticket-card { margin-block: .9rem; padding: 1.25rem 1.4rem; }
        .ticket-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
        .ticket-title { margin: 0; font-family: inherit; font-size: 1.13rem; font-weight: 650; }
        .ticket-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .55rem; margin: 1rem 0; }
        .meta-label { color: var(--muted); font-size: .88rem; }
        .date { flex: 0 0 auto; padding-top: .1rem; color: var(--muted); font-size: .85rem; }
        .badge { display: inline-flex; align-items: center; border: 1px solid #ead2dc; border-radius: 999px; padding: .18rem .65rem; background: var(--rose-soft); color: #71334d; font-size: .82rem; font-weight: 650; }
        .badge-status { border-color: #e5dce1; background: #f5f1f3; color: #51454d; }
        .ticket-action { font-size: .92rem; font-weight: 650; }
        .empty-state { padding: 1.5rem; border: 1px dashed #d9c5ce; border-radius: 12px; color: var(--muted); text-align: center; }
        .form-card { max-width: 680px; padding: clamp(1.2rem, 4vw, 2rem); }
        label { display: block; margin: 1.15rem 0 .4rem; color: #44343d; font-size: .94rem; font-weight: 650; }
        input, textarea, select {
            display: block; width: 100%; border: 1px solid #d9c9d0; border-radius: 7px; padding: .75rem .85rem;
            background: #fff; color: var(--ink); font: inherit; transition: border-color .15s, box-shadow .15s;
        }
        textarea { min-height: 150px; resize: vertical; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--rose); box-shadow: 0 0 0 3px rgb(168 77 112 / 13%); }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .8rem; margin-top: 1.4rem; }
        .button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; border: 1px solid var(--rose); border-radius: 7px; padding: .55rem 1rem; background: var(--rose); color: white; font: inherit; font-weight: 650; text-decoration: none; cursor: pointer; }
        .button:hover { border-color: var(--rose-dark); background: var(--rose-dark); color: white; }
        .button-secondary { border-color: var(--line); background: white; color: #594751; }
        .button-secondary:hover { border-color: #d9bdc9; background: var(--rose-pale); color: var(--rose-dark); }
        .alert { margin-bottom: 1.5rem; padding: .9rem 1rem; }
        .alert-success { border-color: #cde5d6; background: var(--success-bg); color: var(--success); }
        .alert-error { border-color: #f1cbd0; background: var(--error-bg); color: var(--error); }
        .alert ul { margin: .45rem 0 0; padding-left: 1.25rem; }
        .detail-card { padding: clamp(1.2rem, 4vw, 2rem); }
        .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin: 1.4rem 0 1.8rem; }
        .detail-item { border: 1px solid var(--line); border-radius: 9px; padding: .85rem 1rem; background: var(--rose-pale); }
        .detail-label { display: block; margin-bottom: .25rem; color: var(--muted); font-size: .85rem; }
        .description { white-space: pre-wrap; }
        .section { margin-top: 2rem; }
        .activity { margin: .7rem 0; border-left: 3px solid #d99ab1; border-radius: 0 8px 8px 0; padding: .85rem 1rem; background: var(--rose-pale); }
        .activity-date { display: block; margin-top: .25rem; color: var(--muted); font-size: .84rem; }
        .muted { color: var(--muted); }
        .back-link { display: inline-block; margin-bottom: 1.25rem; font-size: .93rem; font-weight: 600; }
        @media (max-width: 560px) {
            .nav { min-height: 66px; flex-wrap: wrap; justify-content: flex-start; gap: .3rem 1rem; padding-block: .65rem; }
            .brand { width: 100%; }
            .nav-link { font-size: .85rem; }
            main { padding-top: 2rem; }
            .ticket-card { padding: 1rem; }
            .ticket-heading { display: block; }
            .date { display: block; margin-top: .35rem; }
            .detail-grid { grid-template-columns: 1fr; gap: .7rem; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="nav" aria-label="Navigation principale">
            <a class="brand" href="{{ route('tickets.index') }}">HelpDesk Express</a>
            <a class="nav-link" href="{{ route('tickets.index') }}">Accueil / Liste des demandes</a>
            <a class="nav-link" href="{{ route('tickets.create') }}">Créer une demande</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <p class="alert alert-success" role="status">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
