<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Desk</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, sans-serif; background: #f4f6fa; color: #172033; }
        * { box-sizing: border-box; } body { margin: 0; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 250px 1fr; }
        aside { background: #111a2e; color: #d8e0ef; padding: 30px 22px; }
        .brand { color: white; font-size: 20px; font-weight: 750; margin-bottom: 42px; }
        .nav-label { color: #8290aa; font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; margin: 28px 0 12px; }
        .nav-item { display: block; padding: 11px 13px; color: #d8e0ef; border-radius: 8px; margin: 4px 0; font-size: 14px; }
        .nav-item.active { background: #263653; color: white; }
        main { padding: 38px clamp(22px, 4vw, 58px); }
        .eyebrow { color: #65728a; font-size: 13px; font-weight: 600; }
        h1 { margin: 8px 0; font-size: 30px; letter-spacing: -.8px; }
        .muted { color: #718096; }
        .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin: 30px 0; }
        .card, .panel { background: white; border: 1px solid #e5e9f0; border-radius: 13px; padding: 20px; box-shadow: 0 2px 8px #17203308; }
        .metric { font-size: 29px; font-weight: 750; margin: 12px 0 4px; }
        .panel { margin-top: 18px; } .panel h2 { font-size: 17px; margin: 0 0 8px; }
        .status { display: inline-block; border-radius: 30px; padding: 5px 9px; background: #eef2f8; color: #53627a; font-size: 12px; }
        @media (max-width: 900px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 620px) { .shell { grid-template-columns: 1fr; } aside { display: none; } .grid { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <div class="brand">◈ Service Desk</div>
        <div class="nav-label">Workspace</div>
        <div class="nav-item active">Overview</div><div class="nav-item">Tickets</div>
        <div class="nav-item">My assignments</div><div class="nav-item">Assets</div>
        <div class="nav-label">Management</div>
        <div class="nav-item">People & teams</div><div class="nav-item">SLA policies</div><div class="nav-item">Reports</div>
    </aside>
    <main>
        <div class="eyebrow">SERVICE OPERATIONS / OVERVIEW</div>
        <h1>Service desk overview</h1>
        <p class="muted">Your operational workspace is being prepared. Live metrics will appear when ticket workflows are implemented.</p>
        <section class="grid">
            <article class="card"><div class="muted">Open tickets</div><div class="metric">—</div><span class="status">Ticket module pending</span></article>
            <article class="card"><div class="muted">Unassigned</div><div class="metric">—</div><span class="status">Assignment engine pending</span></article>
            <article class="card"><div class="muted">SLA at risk</div><div class="metric">—</div><span class="status">SLA engine pending</span></article>
            <article class="card"><div class="muted">Resolved today</div><div class="metric">—</div><span class="status">Reporting pending</span></article>
        </section>
        <section class="panel"><h2>Foundation initialized</h2><p class="muted">Laravel + Blade entry point. Next milestone: identity, organization structure and ticket persistence.</p></section>
    </main>
</div>
</body>
</html>
