<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          void:    '#070A10',
          panel:   '#10141D',
          panel2:  '#151B27',
          line:    '#232C3D',
          cyan:    '#5EC9E8',
          cyanDim: '#2A4A56',
          crimson: '#D9554B',
          crimsonDim: '#3A1F1F',
          amberSig:'#E0AA4E',
          steel:   '#8A93A3',
          steelDim:'#5A6172',
        },
        fontFamily: {
          display: ['Orbitron', 'sans-serif'],
          body: ['Inter', 'sans-serif'],
        },
      }
    }
  }
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">

<style>
  :root {
    --ink:        #E7EAF0;
    --ink-soft:   #8A93A3;
    --ink-faint:  #4B5363;

    --paper:      #070A10;
    --paper-card: #10141D;
    --paper-line: #232C3D;
    --paper-soft: #151B27;

    --olive:      #5EC9E8;
    --olive-deep: #2A8BAE;
    --olive-soft: #122733;
    --olive-text: #8FE0F7;

    --gold:       #E0AA4E;
    --gold-soft:  #2E2515;

    --rust:       #D9554B;
    --rust-soft:  #2E1416;
    --rust-text:  #F4948B;

    --forest:     #49C98A;
    --forest-soft:#0F2A1E;
    --forest-text:#7BEAB1;

    --amber:      #E0AA4E;
    --amber-soft: #2E2515;

    --radius-sm:  2px;
    --radius-md:  3px;
    --radius-lg:  4px;
    --notch:      14px;
    --shadow-card: 0 0 0 1px rgba(94,201,232,0.05), 0 8px 28px rgba(0,0,0,0.55);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: var(--paper);
    background-image:
      linear-gradient(rgba(94,201,232,0.035) 1px, transparent 1px),
      linear-gradient(90deg, rgba(94,201,232,0.035) 1px, transparent 1px),
      radial-gradient(circle at 8% 8%, rgba(94,201,232,0.07) 0%, transparent 38%),
      radial-gradient(circle at 95% 92%, rgba(217,85,75,0.05) 0%, transparent 38%);
    background-size: 24px 24px, 24px 24px, auto, auto;
    color: var(--ink);
    font-size: 14px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
  }

  h1, h2, h3, .card-title, .logo-text, .sidebar-brand {
    font-family: 'Orbitron', 'Inter', sans-serif;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .layout { display: flex; min-height: 100vh; }

  .sidebar {
    width: 68px;
    background: var(--paper-card);
    color: var(--ink);
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    border-right: 1px solid var(--paper-line);
    position: relative;
    z-index: 20;
  }
  .sidebar-brand {
    width: 100%;
    padding: 18px 0;
    border-bottom: 1px solid var(--paper-line);
    font-weight: 700;
    font-size: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--olive-text);
    position: relative;
  }
  .sidebar-brand i { font-size: 22px; }
  .sidebar-brand::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 50%; transform: translateX(-50%);
    width: 28px; height: 2px;
    background: var(--olive);
    box-shadow: 0 0 8px var(--olive);
  }

  .sidebar-nav { flex: 1; padding: 14px 0; display: flex; flex-direction: column; align-items: center; width: 100%; }
  .sidebar-link {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px; height: 44px;
    color: var(--ink-soft);
    text-decoration: none;
    font-size: 0;
    border-radius: var(--radius-md);
    margin-bottom: 8px;
    transition: background 0.15s ease, color 0.15s ease;
  }
  .sidebar-link i { font-size: 19px; }
  .sidebar-link:hover { background: rgba(94,201,232,0.08); color: var(--ink); }
  .sidebar-link.active {
    background: rgba(94,201,232,0.12);
    color: var(--olive-text);
    box-shadow: inset 0 0 0 1px rgba(94,201,232,0.3), 0 0 14px rgba(94,201,232,0.18);
  }
  .sidebar-link.active::before {
    content: '';
    position: absolute;
    left: -1px; top: 50%; transform: translateY(-50%);
    width: 3px; height: 18px;
    background: var(--olive);
    box-shadow: 0 0 8px var(--olive);
  }
  .sidebar-link::after {
    content: attr(data-label);
    position: absolute;
    left: 56px;
    top: 50%; transform: translateY(-50%) translateX(-6px);
    background: #0B0E14;
    border: 1px solid var(--paper-line);
    color: var(--ink);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 6px 10px;
    border-radius: var(--radius-sm);
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.12s ease, transform 0.12s ease;
    box-shadow: 0 4px 14px rgba(0,0,0,0.4);
    z-index: 50;
  }
  .sidebar-link:hover::after {
    opacity: 1;
    transform: translateY(-50%) translateX(0);
  }

  .sidebar-footer { padding: 16px 0; border-top: 1px solid var(--paper-line); display: flex; justify-content: center; width: 100%; }
  .sidebar-footer a {
    position: relative;
    display: flex; align-items: center; justify-content: center;
    width: 40px; height: 40px;
    color: var(--ink-faint);
    text-decoration: none;
    font-size: 0;
    border-radius: var(--radius-md);
    transition: color 0.15s ease, background 0.15s ease;
  }
  .sidebar-footer a i { font-size: 18px; }
  .sidebar-footer a:hover { color: var(--rust-text); background: rgba(217,85,75,0.08); }
  .sidebar-footer a::after {
    content: attr(data-label);
    position: absolute;
    left: 52px;
    background: #0B0E14;
    border: 1px solid var(--paper-line);
    color: var(--rust-text);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    padding: 6px 10px;
    border-radius: var(--radius-sm);
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.12s ease;
  }
  .sidebar-footer a:hover::after { opacity: 1; }

  .main-content { flex: 1; min-width: 0; display: flex; flex-direction: column; }
  .topbar {
    background: var(--paper-card);
    border-bottom: 1px solid var(--paper-line);
    padding: 0 28px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
  }
  .topbar::before {
    content: 'SYS // PERPUSTAKAAN.NET';
    position: absolute;
    left: 28px; top: -1px;
    font-family: 'Share Tech Mono', monospace;
    font-size: 9.5px;
    letter-spacing: 0.1em;
    color: var(--ink-faint);
    transform: translateY(-100%);
    padding: 2px 8px;
    background: var(--paper);
    border: 1px solid var(--paper-line);
    border-bottom: none;
    border-radius: 3px 3px 0 0;
  }
  .topbar h1 {
    font-size: 14px; font-weight: 700; color: var(--ink); letter-spacing: 0.08em;
  }
  .topbar h1::before { content: '▣ '; color: var(--olive); }
  .topbar-user {
    font-size: 12px; color: var(--ink-soft); font-weight: 600;
    font-family: 'Share Tech Mono', monospace; text-transform: none; letter-spacing: 0;
    display: flex; align-items: center; gap: 6px;
    padding: 5px 12px;
    background: var(--paper-soft);
    border: 1px solid var(--paper-line);
    border-radius: var(--radius-sm);
  }
  .topbar-user i { font-size: 15px; color: var(--olive); }
  .content { padding: 28px; max-width: 1320px; flex: 1; }

  .metrics {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 0;
    margin-bottom: 28px;
    background: var(--paper-card);
    border: 1px solid var(--paper-line);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    overflow: hidden;
  }
  .metric {
    background: transparent;
    border: none;
    border-right: 1px solid var(--paper-line);
    border-radius: 0;
    padding: 18px 22px;
    box-shadow: none;
    position: relative;
  }
  .metric:last-child { border-right: none; }
  .metric::before {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 100%; height: 2px;
    background: var(--olive);
    opacity: 0.5;
  }
  .metric-label {
    font-size: 10.5px;
    color: var(--ink-soft);
    margin-bottom: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    display: flex; align-items: center; gap: 6px;
  }
  .metric-label i { font-size: 14px; color: var(--olive); }
  .metric-value {
    font-size: 27px; font-weight: 700; font-family: 'Share Tech Mono', monospace;
    color: var(--ink); letter-spacing: 0.01em;
  }
  .metric-sub { font-size: 10.5px; color: var(--ink-faint); margin-top: 6px; font-family: 'Share Tech Mono', monospace; }

  .card {
    background: var(--paper-card);
    border: 1px solid var(--paper-line);
    border-radius: 0;
    clip-path: polygon(
      var(--notch) 0, 100% 0, 100% calc(100% - var(--notch)),
      calc(100% - var(--notch)) 100%, 0 100%, 0 var(--notch)
    );
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: var(--shadow-card);
    position: relative;
  }
  .card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 22px; border-bottom: 1px solid var(--paper-line); gap: 12px; flex-wrap: wrap;
    background: var(--paper-soft);
  }
  .card-title {
    font-size: 12.5px; font-weight: 700; color: var(--ink); letter-spacing: 0.06em;
    display: flex; align-items: center; gap: 8px;
  }
  .card-title::before { content: '◆'; color: var(--olive); font-size: 9px; }

  .btn {
    font-family: 'Inter', sans-serif;
    font-size: 12px; font-weight: 600; padding: 9px 18px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--paper-line); background: var(--paper-soft); color: var(--ink);
    cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
    text-transform: uppercase; letter-spacing: 0.05em;
    transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    clip-path: polygon(6px 0, 100% 0, 100% 100%, 0 100%, 0 6px);
  }
  .btn:hover { background: #1A2230; border-color: var(--olive-deep); }
  .btn-primary { background: var(--olive-deep); color: #051219; border-color: var(--olive); font-weight: 700; box-shadow: 0 0 0 1px rgba(94,201,232,0.2); }
  .btn-primary:hover { background: var(--olive); box-shadow: 0 0 18px rgba(94,201,232,0.4); }
  .btn-sm { font-size: 10.5px; padding: 6px 13px; }
  .btn-danger { background: var(--rust-soft); color: var(--rust-text); border-color: #5A2424; }
  .btn-danger:hover { background: #471C1E; box-shadow: 0 0 14px rgba(217,85,75,0.3); }

  .badge {
    display: inline-flex; align-items: center; font-size: 10px; padding: 4px 11px;
    border-radius: 0; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;
    clip-path: polygon(6px 0, 100% 0, 100% calc(100% - 6px), calc(100% - 6px) 100%, 0 100%, 0 6px);
    font-family: 'Share Tech Mono', monospace;
  }
  .badge-success { background: var(--forest-soft); color: var(--forest-text); box-shadow: inset 0 0 0 1px rgba(73,201,138,0.25); }
  .badge-warning { background: var(--amber-soft); color: var(--amber); box-shadow: inset 0 0 0 1px rgba(224,170,78,0.25); }
  .badge-danger  { background: var(--rust-soft); color: var(--rust-text); box-shadow: inset 0 0 0 1px rgba(217,85,75,0.25); }

  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th {
    text-align: left; font-size: 10px; font-weight: 700; color: var(--ink-soft);
    padding: 12px 22px; border-bottom: 1px solid var(--paper-line); background: var(--paper-soft);
    text-transform: uppercase; letter-spacing: 0.07em;
  }
  td { padding: 12px 22px; border-bottom: 1px solid #161D2A; color: var(--ink); font-family: 'Inter', sans-serif; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(94,201,232,0.035); }
  .empty-row { text-align: center; color: var(--ink-faint); padding: 2.5rem !important; font-style: italic; }

  .form-card {
    background: var(--paper-card); border: 1px solid var(--paper-line);
    clip-path: polygon(
      var(--notch) 0, 100% 0, 100% calc(100% - var(--notch)),
      calc(100% - var(--notch)) 100%, 0 100%, 0 var(--notch)
    );
    padding: 24px; max-width: 560px; box-shadow: var(--shadow-card);
  }
  .form-group { margin-bottom: 15px; }
  .form-group label {
    font-size: 10.5px; font-weight: 700; color: var(--ink-soft); display: block; margin-bottom: 6px;
    letter-spacing: 0.06em; text-transform: uppercase;
  }
  .form-group input, .form-group select, .form-group textarea {
    width: 100%; padding: 10px 13px; border: 1px solid #2A3244; border-radius: var(--radius-sm);
    font-size: 13.5px; outline: none; font-family: 'Inter', inherit; background: #0B0E14; color: var(--ink);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .form-group input::placeholder, .form-group textarea::placeholder { color: var(--ink-faint); }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: var(--olive); box-shadow: 0 0 0 3px rgba(94,201,232,0.15), 0 0 14px rgba(94,201,232,0.12);
  }
  .form-actions { display: flex; gap: 8px; margin-top: 20px; }
  .multi-row { display: flex; gap: 8px; margin-bottom: 8px; align-items: center; }
  .multi-row input, .multi-row select { flex: 1; }

  .alert {
    padding: 12px 18px; font-size: 13px; margin-bottom: 18px;
    font-weight: 500; border-radius: var(--radius-sm);
    font-family: 'Inter', sans-serif;
  }
  .alert-success { background: var(--forest-soft); color: var(--forest-text); box-shadow: inset 3px 0 0 var(--forest); }
  .alert-danger  { background: var(--rust-soft); color: var(--rust-text); box-shadow: inset 3px 0 0 var(--rust); }
  .alert-warning { background: var(--amber-soft); color: var(--amber); box-shadow: inset 3px 0 0 var(--amber); }

  .page-title { font-size: 16px; font-weight: 700; margin-bottom: 4px; font-family: 'Orbitron', sans-serif; text-transform: uppercase; letter-spacing: 0.06em; }
  .page-sub { font-size: 13px; color: var(--ink-soft); margin-bottom: 20px; font-family: 'Inter', sans-serif; }

  .search-box { display: flex; align-items: center; gap: 8px; flex: 1; max-width: 320px; }
  .search-box input {
    flex: 1; padding: 9px 13px; border: 1px solid #2A3244; border-radius: var(--radius-sm);
    font-size: 13px; outline: none; background: #0B0E14; color: var(--ink);
  }

  ::-webkit-scrollbar { width: 9px; height: 9px; }
  ::-webkit-scrollbar-track { background: var(--paper); }
  ::-webkit-scrollbar-thumb { background: #2A3244; border-radius: 0; }
  ::-webkit-scrollbar-thumb:hover { background: var(--olive-deep); }
</style>
