<?php

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';
?>

<nav class="navbar">
    <div class="container flex-between" style="height: 100%;">
        <a href="index.php" class="navbar-brand">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
            MyWallet
        </a>
        <div style="display:flex; align-items:center; gap:1rem;">
            <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                Dashboard
            </a>
            <a href="historico.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'historico.php' ? 'active' : '' ?>">
                Histórico
            </a>
            <span class="text-muted text-sm">Olá, <?= sanitizar($nomeUsuario) ?></span>
            <a href="logout.php" class="btn btn-danger" style="padding: 0.45rem 1rem; font-size:0.82rem;">
                Sair
            </a>
        </div>
    </div>
</nav>

<style>
    .navbar {
        height: 62px;
        background: rgba(10, 14, 26, 0.85);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .navbar-brand {
        font-family: var(--font-head);
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-primary);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .nav-link {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 500;
        padding: 0.3rem 0;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    .nav-link:hover, .nav-link.active {
        color: var(--text-primary);
        border-bottom-color: var(--accent-blue);
    }
</style>
