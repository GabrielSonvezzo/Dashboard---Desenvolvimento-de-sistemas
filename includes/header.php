<?php

$tituloPagina = $tituloPagina ?? 'MyWallet';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitizar($tituloPagina) ?> — MyWallet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-deep:      #0a0e1a;    
            --bg-card:      #111827;       
            --bg-input:     #1c2535;       
            --border:       #1e2d45;       
            --text-primary: #f0f4ff;       
            --text-muted:   #6b7a99;       
            --accent-green: #10d98a;       
            --accent-red:   #ff5c7a;       
            --accent-blue:  #3b7aff;       
            --accent-gold:  #f5c518;       
            --radius:       14px;          
            --shadow:       0 8px 32px rgba(0,0,0,0.4);
            --font-head:    'Sora', sans-serif;
            --font-body:    'DM Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-deep);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
            background-image:
                linear-gradient(rgba(59,122,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,122,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.7rem 1.4rem;
            border-radius: 8px;
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s ease;
            letter-spacing: 0.02em;
        }
        .btn-primary {
            background: var(--accent-blue);
            color: #fff;
        }
        .btn-primary:hover { background: #2a65e8; transform: translateY(-1px); }

        .btn-danger {
            background: transparent;
            color: var(--accent-red);
            border: 1px solid var(--accent-red);
        }
        .btn-danger:hover { background: var(--accent-red); color: #fff; }

        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { color: var(--text-primary); border-color: var(--text-muted); }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
        }
        .badge-green { background: rgba(16,217,138,0.12); color: var(--accent-green); }
        .badge-red   { background: rgba(255,92,122,0.12); color: var(--accent-red); }

        .alert {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 1rem;
        }
        .alert-error   { background: rgba(255,92,122,0.1);  border: 1px solid rgba(255,92,122,0.3);  color: #ff8fa3; }
        .alert-success { background: rgba(16,217,138,0.1);  border: 1px solid rgba(16,217,138,0.3);  color: var(--accent-green); }
        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: 0.95rem;
            transition: border-color 0.2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--accent-blue); }
        .form-control option { background: var(--bg-card); }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .grid-4-form { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 1rem; align-items: end; }
        .flex { display: flex; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .flex-center { display: flex; justify-content: center; align-items: center; }
        .gap-1 { gap: 0.5rem; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .mt-4 { margin-top: 2rem; }
        .text-center { text-align: center; }
        .text-green { color: var(--accent-green); }
        .text-red   { color: var(--accent-red); }
        .text-muted { color: var(--text-muted); }
        .text-sm    { font-size: 0.85rem; }
        .font-head  { font-family: var(--font-head); }
        .fw-700     { font-weight: 700; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim { animation: fadeInUp 0.45s ease both; }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }
        .anim-delay-3 { animation-delay: 0.3s; }

        @media (max-width: 768px) {
            .grid-3 { grid-template-columns: 1fr; }
            .grid-4-form { grid-template-columns: 1fr 1fr; }
            .grid-4-form .btn { grid-column: span 2; }
        }
    </style>
</head>
<body>
