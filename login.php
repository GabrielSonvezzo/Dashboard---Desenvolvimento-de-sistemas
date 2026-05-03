<?php

require_once 'session_init.php'; 
require_once 'funcoes.php';      

if ($_SESSION['usuario_logado'] === true) {
    header('Location: index.php');
    exit();
}

$usuariosValidos = [
    'admin' => password_hash('admin123', PASSWORD_DEFAULT),
    'aluno' => password_hash('senha456', PASSWORD_DEFAULT),
];

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = sanitizar($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? ''; 

    if (empty($usuario) || empty($senha)) {
        $erro = 'Preencha todos os campos.';

    } elseif (!array_key_exists($usuario, $usuariosValidos)) {
        $erro = 'Usuário ou senha inválidos.';

    } elseif (!password_verify($senha, $usuariosValidos[$usuario])) {
        $erro = 'Usuário ou senha inválidos.';

    } else {
        $_SESSION['usuario_logado'] = true;
        $_SESSION['usuario_nome']   = ucfirst($usuario); 
        header('Location: index.php');
        exit();
    }
}

$tituloPagina = 'Login';
require_once 'funcoes.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MyWallet</title>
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
            --radius:       14px;
            --font-head:    'Sora', sans-serif;
            --font-body:    'DM Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-deep);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image:
                linear-gradient(rgba(59,122,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,122,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,122,255,0.08) 0%, transparent 70%);
            top: -100px;
            left: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16,217,138,0.06) 0%, transparent 70%);
            bottom: -80px;
            right: -80px;
            pointer-events: none;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
            animation: fadeInUp 0.5s ease both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-header {
            background: linear-gradient(135deg, #111827 0%, #0f1f38 100%);
            border: 1px solid var(--border);
            border-bottom: none;
            border-radius: var(--radius) var(--radius) 0 0;
            padding: 2.5rem;
            text-align: center;
        }

        .login-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-blue), #7b4fff);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 8px 24px rgba(59,122,255,0.35);
        }

        .login-title {
            font-family: var(--font-head);
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .login-subtitle {
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        .login-body {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 0 0 var(--radius) var(--radius);
            padding: 2rem 2.5rem 2.5rem;
        }

        .form-group { margin-bottom: 1.2rem; }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.8rem;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: var(--font-body);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(59,122,255,0.15);
        }

        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, var(--accent-blue), #5b6fff);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: var(--font-head);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 16px rgba(59,122,255,0.3);
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(59,122,255,0.45);
        }

        .alert-error {
            background: rgba(255,92,122,0.1);
            border: 1px solid rgba(255,92,122,0.3);
            color: #ff8fa3;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .credentials-hint {
            background: rgba(16,217,138,0.06);
            border: 1px solid rgba(16,217,138,0.15);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            margin-bottom: 1.2rem;
            font-size: 0.8rem;
            color: #4ede9e;
        }
        .credentials-hint strong { display: block; margin-bottom: 0.2rem; color: var(--accent-green); }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-header">
        <div class="login-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
        </div>
        <div class="login-title">MyWallet</div>
        <div class="login-subtitle">Gestão Financeira Pessoal</div>
    </div>

   
    <div class="login-body">

        <div class="credentials-hint">
            <strong>🔐 Credenciais de Acesso</strong>
            admin / admin123 &nbsp;·&nbsp; aluno / senha456
        </div>

        <?php if (!empty($erro)): ?>
            <div class="alert-error">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?= sanitizar($erro) ?>
            </div>
        <?php endif; ?>

        <!-- action="" envia para a mesma página, method="post" envia dados no corpo HTTP -->
        <form action="" method="post">

            <div class="form-group">
                <label class="form-label" for="usuario">Usuário</label>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <!-- value preserva o texto digitado após erro de login -->
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        class="form-control"
                        placeholder="Digite seu usuário"
                        value="<?= sanitizar($_POST['usuario'] ?? '') ?>"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="senha">Senha</label>
                <div class="input-wrapper">
                    <span class="input-icon">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        class="form-control"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn-login">Entrar no Sistema</button>

        </form>

        <div class="login-footer">PHP Academic Project &copy; <?= date('Y') ?></div>
    </div>
</div>

</body>
</html>
