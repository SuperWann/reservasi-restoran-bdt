<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reservasi Restoran')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f0e0d;
            --surface:   #1a1917;
            --card:      #222120;
            --border:    #2e2c2a;
            --gold:      #c9a84c;
            --gold-dim:  #a07c30;
            --text:      #f0ece4;
            --muted:     #8a8278;
            --danger:    #c0392b;
            --success:   #27ae60;
            --warning:   #e67e22;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(15,14,13,.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: .02em;
        }
        .nav-brand span { color: var(--text); }
        .nav-links { display: flex; gap: .25rem; }
        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-size: .875rem;
            font-weight: 500;
            padding: .45rem 1rem;
            border-radius: 6px;
            transition: color .2s, background .2s;
            letter-spacing: .02em;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--text);
            background: var(--card);
        }

        /* ── MAIN ── */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 2rem 4rem;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.2;
        }
        .page-header p {
            color: var(--muted);
            font-size: .875rem;
            margin-top: .3rem;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .55rem 1.2rem;
            border-radius: 8px;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--gold);
            color: #0f0e0d;
        }
        .btn-primary:hover { background: #d4b05e; transform: translateY(-1px); }
        .btn-secondary {
            background: var(--card);
            color: var(--muted);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover { color: var(--text); border-color: var(--muted); }
        .btn-danger {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { color: var(--text); border-color: var(--muted); }
        .btn-sm { padding: .35rem .8rem; font-size: .8rem; }

        /* ── ALERT ── */
        .alert {
            padding: .9rem 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .alert-success {
            background: rgba(39,174,96,.12);
            border: 1px solid rgba(39,174,96,.3);
            color: #5ddb8e;
        }
        .alert-danger {
            background: rgba(192,57,43,.12);
            border: 1px solid rgba(192,57,43,.3);
            color: #e57368;
        }

        /* ── TABLE ── */
        .table-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: var(--card);
            padding: .9rem 1.2rem;
            text-align: left;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: 1rem 1.2rem;
            font-size: .875rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: rgba(255,255,255,.02); }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: .25rem .7rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .03em;
        }
        .badge-success { background: rgba(39,174,96,.15); color: #5ddb8e; }
        .badge-warning { background: rgba(230,126,34,.15); color: #f0a55a; }
        .badge-danger  { background: rgba(192,57,43,.15);  color: #e57368; }
        .badge-info    { background: rgba(201,168,76,.15); color: var(--gold); }

        /* ── CARDS ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color .2s, transform .2s;
        }
        .card:hover { border-color: var(--gold-dim); transform: translateY(-2px); }
        .card-body { padding: 1.5rem; }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: .4rem;
        }
        .card-text { color: var(--muted); font-size: .875rem; }
        .card-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gold);
            margin-top: .8rem;
        }

        /* ── GRID ── */
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem; }

        /* ── FORM ── */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            max-width: 640px;
        }
        .form-group { margin-bottom: 1.4rem; }
        .form-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--muted);
            margin-bottom: .5rem;
        }
        .form-control {
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: .65rem 1rem;
            color: var(--text);
            font-size: .9rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
            -webkit-appearance: none;
        }
        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,.15);
        }
        .form-control option { background: var(--card); }
        .form-actions {
            display: flex;
            gap: .75rem;
            margin-top: 1.8rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }

        /* ── DETAIL TABLE ── */
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table th {
            width: 180px;
            padding: .85rem 1rem;
            text-align: left;
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        .detail-table td {
            padding: .85rem 1rem;
            color: var(--text);
            font-size: .9rem;
            border-bottom: 1px solid var(--border);
        }
        .detail-table tr:last-child th,
        .detail-table tr:last-child td { border-bottom: none; }

        /* ── STATS ── */
        .stats-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.2rem 1.4rem;
        }
        .stat-label { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); }
        .stat-value { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--gold); margin-top: .25rem; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
        .empty-state p { font-size: .95rem; }

        /* ── CATEGORY TAG ── */
        .cat-tag {
            display: inline-block;
            padding: .2rem .65rem;
            border-radius: 4px;
            font-size: .72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .cat-makanan  { background: rgba(201,168,76,.12); color: var(--gold); }
        .cat-minuman  { background: rgba(41,182,246,.12); color: #7dd3fc; }
        .cat-dessert  { background: rgba(244,114,182,.12); color: #f9a8d4; }
    </style>
</head>
<body>

<nav>
    <a class="nav-brand" href="/">✦ <span>Reservasi</span> Restoran</a>
    <div class="nav-links">
        <a href="/reservations" class="{{ request()->is('reservations*') ? 'active' : '' }}">Reservasi</a>
        <a href="/menus"        class="{{ request()->is('menus*')        ? 'active' : '' }}">Menu</a>
        <a href="/tables"       class="{{ request()->is('tables*')       ? 'active' : '' }}">Meja</a>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">✕ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>