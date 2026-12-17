<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Hama — Monitoring &amp; Kontrol</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ink:   '#0c100e',
            panel: '#141b17',
            line:  '#24312a',
            muted: '#8fa096',
            leaf:  '#3ddc84',
          },
          fontFamily: {
            sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'],
            mono: ['"IBM Plex Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <style>
    /* Palet status mengikuti firmware: AMAN hijau, WASPADA kuning berkedip, BAHAYA merah berdenyut */
    :root {
      --aman: #3ddc84;
      --waspada: #fbbf24;
      --bahaya: #f87171;
      --line: #24312a;
      --panel: #141b17;
      --muted: #8fa096;
    }
    body { background: #0c100e; }

    .panel { background: var(--panel); border: 1px solid var(--line); border-radius: 10px; }
    .label { font-size: 10px; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); font-weight: 600; }

    /* Kartu status utama */
    .hero { border-left: 3px solid var(--aman); }
    .hero[data-status="WASPADA"] { border-left-color: var(--waspada); }
    .hero[data-status="BAHAYA"]  { border-left-color: var(--bahaya); }
    #status-text { font-family: 'IBM Plex Mono', monospace; font-size: 34px; line-height: 1; font-weight: 600; letter-spacing: .08em; }
    [data-status="AMAN"]    #status-text, [data-status="AMAN"]    .dot { color: var(--aman); background: var(--aman); }
    [data-status="WASPADA"] #status-text, [data-status="WASPADA"] .dot { color: var(--waspada); background: var(--waspada); }
    [data-status="BAHAYA"]  #status-text, [data-status="BAHAYA"]  .dot { color: var(--bahaya); background: var(--bahaya); }
    .dot { width: 10px; height: 10px; border-radius: 999px; display: inline-block; }
    @keyframes blink { 0%,100% { opacity: 1; } 50% { opacity: .2; } }
    @keyframes throb { 0%,100% { transform: scale(1); } 50% { transform: scale(1.08); } }
    [data-status="WASPADA"] .dot, [data-status="WASPADA"] #status-text { animation: blink 1.1s infinite; }
    [data-status="BAHAYA"]  .dot, [data-status="BAHAYA"]  #status-text { animation: throb 1s infinite; }

    /* Nilai tile berubah warna sesuai keadaan */
    #val-gerak[data-state="1"]      { color: var(--waspada); }
    #val-alarm[data-state="ACTIVE"] { color: var(--bahaya); }
    #val-lonceng[data-state="ON"]   { color: var(--aman); }
    #val-jarak[data-near="1"]       { color: var(--bahaya); }

    /* Indikator koneksi di nav */
    .conn { width: 8px; height: 8px; }
    .conn[data-on="1"] { background: var(--aman); }
    .conn[data-on="0"] { background: #5a6a61; }

    /* Tombol */
    .btn { border-radius: 8px; padding: 8px 12px; font-size: 13px; font-weight: 600; border: 1px solid var(--line);
           background: #1a231e; color: #dfe7e1; transition: filter .15s, transform .05s; }
    .btn:hover  { filter: brightness(1.2); }
    .btn:active { transform: translateY(1px); }
    .btn-mode   { font-family: 'IBM Plex Mono', monospace; letter-spacing: .08em; }
    .btn-sm     { padding: 6px 10px; font-size: 12px; }
    .btn-on-buzzer  { background: rgba(248,113,113,.12);  border-color: rgba(248,113,113,.4);  color: #fca5a5; }
    .btn-on-led     { background: rgba(251,191,36,.12);   border-color: rgba(251,191,36,.4);   color: #fcd34d; }
    .btn-on-lonceng { background: rgba(61,220,132,.12);   border-color: rgba(61,220,132,.4);   color: #86efac; }
    .btn-off        { background: transparent; color: var(--muted); }

    /* Badge tabel */
    .badge { display: inline-block; font-family: 'IBM Plex Mono', monospace; font-size: 11px; line-height: 1;
             padding: 3px 8px; border-radius: 999px; border: 1px solid var(--line); color: #b8c4bc; }
    .badge-AMAN,    .badge-AUTO   { color: #6ee7a8; border-color: rgba(61,220,132,.35); background: rgba(61,220,132,.08); }
    .badge-WASPADA, .badge-MANUAL { color: #fcd34d; border-color: rgba(251,191,36,.35); background: rgba(251,191,36,.08); }
    .badge-BAHAYA,  .badge-ACTIVE, .badge-ON { color: #fca5a5; border-color: rgba(248,113,113,.4); background: rgba(248,113,113,.1); }
    .badge-BLINK                  { color: #fcd34d; border-color: rgba(251,191,36,.35); background: rgba(251,191,36,.08); }
    .badge-OFF                    { color: var(--muted); background: rgba(255,255,255,.03); }

    /* Tabel */
    .tbl { width: 100%; font-size: 13px; }
    .tbl th { text-align: left; font-size: 10px; letter-spacing: .12em; text-transform: uppercase;
              color: var(--muted); font-weight: 600; padding: 8px 10px; border-bottom: 1px solid var(--line); }
    .tbl td { padding: 8px 10px; border-bottom: 1px solid rgba(36,49,42,.55); white-space: nowrap; }
    .tbl tbody tr:hover td { background: rgba(255,255,255,.02); }
  </style>
</head>
<body class="bg-ink text-slate-200 min-h-screen font-sans antialiased">
  <nav class="sticky top-0 z-20 bg-ink/90 backdrop-blur border-b border-line">
    <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <span class="w-2.5 h-2.5 rounded-sm bg-leaf shrink-0" aria-hidden="true"></span>
        <span class="font-semibold tracking-tight truncate">Smart Hama</span>
        <span class="text-xs text-muted hidden sm:inline">Monitoring &amp; Kontrol</span>
      </div>
      <div class="flex items-center gap-4 text-xs shrink-0">
        <span class="hidden md:flex items-center gap-1.5">
          <span id="conn-dot" class="dot conn" data-on="0"></span>
          <span id="conn-text" class="text-muted">menghubungkan</span>
        </span>
        <span class="flex items-center gap-2">
          <span class="text-muted">Mode</span>
          <span id="nav-mode" class="font-mono font-semibold px-2 py-0.5 rounded border border-line bg-panel text-leaf">—</span>
        </span>
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-4 py-5 space-y-5">
    @yield('content')
  </main>

  @stack('scripts')
</body>
</html>
