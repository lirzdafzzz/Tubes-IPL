<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') === 'Laravel' ? 'StyleHub' : config('app.name', 'StyleHub') }}</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #263b43;
            --muted: #718087;
            --paper: #eeebe5;
            --surface: #fffdfa;
            --orange: #d94f20;
            --orange-dark: #b83c15;
            --line: #dedbd4;
        }

        * { box-sizing: border-box; }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            min-height: 100svh;
            padding: 12px;
            background: var(--paper);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }

        a { color: inherit; }

        .auth-page {
            width: min(1140px, calc(100% - 48px));
            margin: auto;
        }

        .auth-hero {
            display: grid;
            min-height: 450px;
            grid-template-columns: minmax(0, 1fr) 440px;
            overflow: hidden;
            border-radius: 3px;
            background: #d5e8e8;
            box-shadow: 0 12px 30px rgba(38, 59, 67, .1);
        }

        .promo-panel {
            position: relative;
            display: flex;
            min-height: 450px;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            padding: 56px clamp(36px, 6vw, 78px);
            background:
                radial-gradient(ellipse at 87% 14%, rgba(255, 240, 186, .9) 0 11%, transparent 11.5%),
                linear-gradient(125deg, #85c9d6 0%, #c1e0df 49%, #f5d9b8 100%);
        }

        .promo-panel::before,
        .promo-panel::after {
            position: absolute;
            content: "";
            pointer-events: none;
        }

        .promo-panel::before {
            right: -72px;
            bottom: -155px;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255, 255, 255, .58);
            border-radius: 50%;
            box-shadow:
                0 0 0 28px rgba(255, 255, 255, .11),
                0 0 0 62px rgba(255, 255, 255, .09),
                0 0 0 100px rgba(255, 255, 255, .07);
        }

        .promo-panel::after {
            top: 0;
            right: 0;
            width: 42%;
            height: 100%;
            background: linear-gradient(135deg, transparent 20%, rgba(243, 163, 83, .3) 20% 44%, transparent 44%);
            clip-path: polygon(25% 0, 100% 0, 100% 100%, 0 100%);
        }

        .promo-copy { position: relative; z-index: 1; max-width: 450px; }

        .promo-eyebrow {
            margin: 0 0 15px;
            color: #176c7d;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2.2px;
        }

        .promo-copy h2 {
            margin: 0;
            color: #f5b52d;
            font-size: clamp(42px, 5.3vw, 68px);
            font-style: italic;
            font-weight: 900;
            letter-spacing: -2.7px;
            line-height: .96;
            text-shadow: 0 2px 0 rgba(255, 255, 255, .24);
            text-transform: uppercase;
        }

        .promo-copy h2 span {
            display: block;
            padding-left: 32px;
            color: #fff8df;
        }

        .promo-copy p:last-child {
            max-width: 300px;
            margin: 21px 0 0;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.65;
            text-shadow: 0 1px 5px rgba(38, 59, 67, .25);
        }

        .sun-shape {
            position: absolute;
            right: 8%;
            bottom: 11%;
            width: 126px;
            height: 126px;
            border-radius: 50%;
            background: #f7d500;
            box-shadow: 0 0 0 16px rgba(247, 213, 0, .15);
        }

        .auth-card {
            overflow: hidden;
            background: var(--surface);
            padding: 30px 32px;
        }

        .auth-card h1 {
            margin: 0;
            color: var(--ink);
            font-size: 27px;
            letter-spacing: -.7px;
        }

        .auth-intro {
            margin: 8px 0 16px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .auth-form label {
            display: block;
            margin: 11px 0 5px;
            color: #42545b;
            font-size: 12px;
            font-weight: 700;
        }

        .auth-form input,
        .auth-form select,
        .auth-form textarea {
            display: block;
            width: 100%;
            min-height: 39px;
            padding: 9px 12px;
            border: 1px solid var(--line);
            border-radius: 5px;
            outline: none;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-size: 13px;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        .auth-form textarea { min-height: 60px; resize: vertical; }

        .auth-form input:focus,
        .auth-form select:focus,
        .auth-form textarea:focus {
            border-color: #e58b48;
            box-shadow: 0 0 0 3px rgba(229, 139, 72, .14);
        }

        .auth-form .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
        }

        .auth-form .remember-row input {
            width: 15px;
            min-height: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--orange);
        }

        .submit-button {
            width: 100%;
            min-height: 42px;
            margin-top: 16px;
            border: 0;
            border-radius: 24px;
            background: var(--orange);
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .2px;
            transition: background .16s ease, transform .16s ease;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            background: var(--orange-dark);
        }

        .form-error {
            margin: 0 0 17px;
            padding: 10px 13px;
            border: 1px solid #f5c1b6;
            border-radius: 6px;
            background: #fff4f1;
        }

        .error {
            margin: 4px 0;
            color: #ae321d;
            font-size: 12px;
            line-height: 1.45;
        }

        .field-error { margin: 6px 0 0; }
        .form-link { margin: 16px 0 0; color: var(--muted); font-size: 12px; text-align: center; }
        .form-link a { color: var(--orange); font-weight: 800; text-decoration: none; }
        .form-link a:hover { text-decoration: underline; }
        .field-group[hidden] { display: none; }

        @media (max-width: 900px) {
            .auth-page { width: min(100% - 32px, 720px); }
            .auth-hero { grid-template-columns: minmax(0, 1fr) 390px; }
            .promo-panel { padding: 40px 32px; }
            .auth-card { padding: 36px 30px; }
        }

        @media (max-width: 680px) {
            body { padding: 18px; }
            .auth-page { width: min(100% - 28px, 520px); }
            .auth-hero { grid-template-columns: 1fr; }
            .promo-panel { min-height: 250px; padding: 36px 30px; }
            .promo-copy h2 { font-size: 44px; }
            .promo-copy p:last-child { max-width: 250px; margin-top: 13px; font-size: 12px; }
            .sun-shape { right: 9%; bottom: 12%; width: 82px; height: 82px; }
            .auth-card { padding: 28px 24px; }
        }

        @media (max-width: 390px) {
            body { padding: 12px; }
            .auth-page { width: calc(100% - 20px); }
            .promo-panel { padding: 30px 22px; }
            .promo-copy h2 { font-size: 38px; }
            .auth-card { padding-right: 20px; padding-left: 20px; }
        }
    </style>
</head>
<body>
    <main class="auth-page">
        <div class="auth-hero">
            <section class="promo-panel" aria-label="Promo fashion">
                <div class="promo-copy">
                    <p class="promo-eyebrow">KOLEKSI PILIHAN</p>
                    <h2>Find your <span>style</span></h2>
                    <p>Temukan gaya yang pas untuk setiap momen. Mulai jelajahi pilihan favoritmu.</p>
                </div>
                <span class="sun-shape" aria-hidden="true"></span>
            </section>

            <section class="auth-card">
                @yield('content')
            </section>
        </div>
    </main>
</body>
</html>
