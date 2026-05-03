<?php

require_once 'session_init.php'; 
require_once 'funcoes.php';      

verificarAutenticacao();

$mensagem = '';
$tipoMensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'limpar') {
        $_SESSION['transacoes'] = [];
        $mensagem = 'Histórico zerado com sucesso!';
        $tipoMensagem = 'success';

    } elseif ($acao === 'adicionar') {

        $descricao = sanitizar($_POST['descricao'] ?? '');
        $valor     = floatval($_POST['valor'] ?? 0);  
        $tipo      = sanitizar($_POST['tipo'] ?? '');

        
        if (empty($descricao)) {
            $mensagem = 'Informe uma descrição para a transação.';
            $tipoMensagem = 'error';
        } elseif ($valor <= 0) {
            $mensagem = 'O valor deve ser maior que zero.';
            $tipoMensagem = 'error';
        } elseif (!in_array($tipo, ['receita', 'despesa'])) {
            $mensagem = 'Selecione um tipo válido (Receita ou Despesa).';
            $tipoMensagem = 'error';
        } else {
            $novaTransacao = [
                'id'        => uniqid('txn_', true),
                'descricao' => $descricao,
                'valor'     => $valor,
                'tipo'      => $tipo,
                'data'      => date('d/m/Y H:i'),
            ];

            $_SESSION['transacoes'][] = $novaTransacao;

            $mensagem = 'Transação adicionada com sucesso!';
            $tipoMensagem = 'success';
        }
    }
}

$transacoes  = $_SESSION['transacoes'];            
$receitas    = calcularReceitas($transacoes);      
$despesas    = calcularDespesas($transacoes);      
$saldo       = calcularSaldo($receitas, $despesas); 
$numTransacoes = count($transacoes);               

$tituloPagina = 'Dashboard';
require_once 'includes/header.php'; 
?>

<style>
    
    .page-content {
        padding: 2rem 0 4rem;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.2rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.5rem 1.8rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.4);
    }

    .summary-card::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 4px;
        border-radius: 4px 0 0 4px;
    }
    .card-receita::before  { background: var(--accent-green); }
    .card-despesa::before  { background: var(--accent-red); }
    .card-saldo            { background: linear-gradient(135deg, #1a3a8f 0%, #0f2460 100%); border-color: #2a4aaf; }
    .card-saldo::before    { background: #7ba3ff; }

    .card-label {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 0.6rem;
    }

    .card-saldo .card-label { color: #a0b8ff; }

    .card-value {
        font-family: var(--font-head);
        font-size: 1.9rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1;
    }

    .card-count {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 0.5rem;
    }

    .transaction-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.8rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.25);
    }

    .card-title {
        font-family: var(--font-head);
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 1.4rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 2fr 1.2fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }

    .btn-add {
        padding: 0.78rem 1.6rem;
        background: linear-gradient(135deg, var(--accent-blue), #5b6fff);
        color: white;
        border: none;
        border-radius: 8px;
        font-family: var(--font-body);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(59,122,255,0.3);
    }
    .btn-add:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(59,122,255,0.45); }

    .actions-row {
        margin-top: 1.4rem;
        display: flex;
        justify-content: center;
        gap: 0.8rem;
    }

    .alert {
        padding: 0.9rem 1.1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        margin-bottom: 1.4rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .alert-success { background: rgba(16,217,138,0.1); border: 1px solid rgba(16,217,138,0.3); color: #4ede9e; }
    .alert-error   { background: rgba(255,92,122,0.1); border: 1px solid rgba(255,92,122,0.3); color: #ff8fa3; }

    @media (max-width: 768px) {
        .summary-cards { grid-template-columns: 1fr; }
        .form-grid { grid-template-columns: 1fr 1fr; }
        .form-grid .btn-add { grid-column: span 2; width: 100%; }
    }
</style>

<?php require_once 'includes/navbar.php'; ?>

<main class="page-content">
    <div class="container">

        <?php if (!empty($mensagem)): ?>
            <div class="alert alert-<?= $tipoMensagem ?> anim">
                <?php if ($tipoMensagem === 'success'): ?>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                <?php else: ?>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?php endif; ?>
                <?= sanitizar($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="summary-cards">

            
            <div class="summary-card card-receita anim">
                <div class="card-label">Total Receitas</div>
                <div class="card-value text-green"><?= formatarMoeda($receitas) ?></div>
                <div class="card-count">
                    <?= count(array_filter($transacoes, fn($t) => $t['tipo'] === 'receita')) ?> entradas
                </div>
            </div>

            
            <div class="summary-card card-despesa anim anim-delay-1">
                <div class="card-label">Total Despesas</div>
                <div class="card-value text-red"><?= formatarMoeda($despesas) ?></div>
                <div class="card-count">
                    <?= count(array_filter($transacoes, fn($t) => $t['tipo'] === 'despesa')) ?> saídas
                </div>
            </div>

            <div class="summary-card card-saldo anim anim-delay-2">
                <div class="card-label">Saldo Disponível</div>
                <div class="card-value" style="color: <?= $saldo >= 0 ? '#7ba3ff' : '#ff8fa3' ?>">
                    <?php if ($saldo < 0): ?>-<?php endif; ?>
                    <?= formatarMoeda($saldo) ?>
                </div>
                <div class="card-count" style="color:#7ba3ff;">
                    <?= $numTransacoes ?> transaç<?= $numTransacoes === 1 ? 'ão' : 'ões' ?> no histórico
                </div>
            </div>

        </div>


        <div class="transaction-card anim anim-delay-3">
            <div class="card-title">
                <svg width="18" height="18" fill="none" stroke="var(--accent-blue)" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nova Transação
            </div>

            <form action="" method="post">
                <input type="hidden" name="acao" value="adicionar">

                <div class="form-grid">
                    <div class="form-group" style="margin:0">
                        <label class="form-label" for="descricao">Descrição</label>
                        <input
                            type="text"
                            id="descricao"
                            name="descricao"
                            class="form-control"
                            placeholder="Ex: Salário, Aluguel, Mercado..."
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="form-group" style="margin:0">
                        <label class="form-label" for="valor">Valor (R$)</label>
                        <input
                            type="number"
                            id="valor"
                            name="valor"
                            class="form-control"
                            placeholder="0,00"
                            min="0.01"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="form-group" style="margin:0">
                        <label class="form-label" for="tipo">Tipo</label>
                        <select id="tipo" name="tipo" class="form-control" required>
                            <option value="receita">📈 Receita</option>
                            <option value="despesa">📉 Despesa</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-add">Adicionar</button>
                </div>
            </form>

            <div class="actions-row">
                <a href="historico.php" class="btn btn-ghost">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Ver Histórico Completo
                </a>

                <?php if ($numTransacoes > 0): ?>
                    <form action="" method="post" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja zerar todo o histórico?')">
                        <input type="hidden" name="acao" value="limpar">
                        <button type="submit" class="btn btn-danger">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            Zerar Mês
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
