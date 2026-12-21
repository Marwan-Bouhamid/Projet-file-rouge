<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme Cinéma — Hello World</title>
    <style>
        :root { color-scheme: dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #0b1120;
            color: #f8fafc;
        }
        main {
            width: 100%;
            max-width: 720px;
            background: #111827;
            border: 1px solid #1f2937;
            border-top: 4px solid #e11d48;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .35);
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(225, 29, 72, .15);
            color: #fb7185;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        h1 { margin: 16px 0 8px; font-size: clamp(24px, 5vw, 32px); line-height: 1.2; }
        p { margin: 0; color: #94a3b8; line-height: 1.6; }
        code { color: #f8fafc; background: #1f2937; padding: 1px 6px; border-radius: 5px; }
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
            margin-top: 28px;
        }
        @media (min-width: 640px) { .grid { grid-template-columns: 1fr 1fr; } }
        .card {
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #1f2937;
            background: #0b1120;
        }
        .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #64748b;
            margin-bottom: 6px;
        }
        .value { font-size: 18px; font-weight: 700; color: #f8fafc; }
        a {
            display: inline-block;
            margin-top: 24px;
            color: #fb7185;
            font-weight: 600;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
        a:focus-visible { outline: 2px solid #fbbf24; outline-offset: 4px; border-radius: 4px; }
    </style>
</head>
<body>
    <main>
        <span class="badge">Sprint 0 — Socle Laravel validé</span>
        <h1>Plateforme Cinéma — Hello World</h1>
        <p>La route <code>/hello</code> répond correctement et affiche les versions de la stack.</p>

        <div class="grid">
            <div class="card">
                <div class="label">Runtime PHP</div>
                <div class="value">PHP {{ $phpVersion }}</div>
            </div>
            <div class="card">
                <div class="label">Framework</div>
                <div class="value">Laravel {{ $laravelVersion }}</div>
            </div>
        </div>

        <a href="{{ url('/') }}">Retour à l'accueil</a>
    </main>
</body>
</html>
