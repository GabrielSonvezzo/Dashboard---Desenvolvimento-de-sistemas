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

    
    } elseif ($acao === 'remover') {
        $idRemover = $_POST['id'] ?? '';

        if (!empty($idRemover)) {
            $_SESSION['transacoes'] = array_values(
                array_filter($_SESSION['transacoes'], fn($t) => $t['id'] !== $idRemover)
            );
            $mensagem = 'Transação removida!';
            $tipoMensagem = 'success';
        }
    }
}

$transacoes  = $_SESSION['transacoes'];
$receitas    = calcularReceitas($transacoes);
$despesas    = calcularDespesas($transacoes);
$saldo       = calcularSaldo($receitas, $despesas);
$transacoesOrdenadas = array_reverse($transacoes);

$tituloPagina = 'Histórico';
require_once 'includes/header.php';
?>

<style>
    .page-content {
        padding: 2rem 0 4rem;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.8rem;
    }

    .page-title {
        font-family: var(--font-head);
        font-size: 1.6rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .page-subtitle {
        color: var(--text-muted);
        font-size: 0.85rem;
        margin-top: 0.2rem;
    }

    .header-actions {
        display: flex;
        gap: 0.8rem;
        align-items: center;
    }

    .mini-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.8rem;
    }

    .mini-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 1rem 1.3rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .mini-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mini-icon-green { background: rgba(16,217,138,0.12); color: var(--accent-green); }
    .mini-icon-red   { background: rgba(255,92,122,0.12); color: var(--accent-red); }
    .mini-icon-blue  { background: rgba(59,122,255,0.12); color: var(--accent-blue); }

    .mini-value {
        font-family: var(--font-head);
        font-size: 1.1rem;
        font-weight: 700;
    }

    .mini-label {
        font-size: 0.72rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-top: 0.1rem;
    }

    .table-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead th {
        padding: 1rem 1.2rem;
        text-align: left;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: var(--text-muted);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background 0.15s;
    }

    tbody tr:last-child { border-bottom: none; }

    tbody tr:hover { background: rgba(255,255,255,0.02); }

    tbody td {
        padding: 1rem 1.2rem;
        font-size: 0.88rem;
        vertical-align: middle;
    }

    .td-data { color: var(--text-muted); font-size: 0.8rem; white-space: nowrap; }

    .td-descricao {
        font-weight: 500;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .td-valor {
        font-family: var(--font-head);
        font-weight: 700;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .td-percentual {
        font-size: 0.8rem;
        color: var(--text-muted);
        white-space: nowrap;
    }

    .percent-bar-wrapper {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .percent-bar {
        height: 4px;
        width: 60px;
        background: var(--border);
        border-radius: 2px;
        overflow: hidden;
    }

    .percent-fill {
        height: 100%;
        background: var(--accent-red);
        border-radius: 2px;
        transition: width 0.4s ease;
    }

    .btn-remove {
        background: transparent;
        border: none;
        cursor: pointer;
        color: var(--text-muted);
        padding: 0.3rem;
        border-radius: 6px;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
    }
    .btn-remove:hover { color: var(--accent-red); background: rgba(255,92,122,0.1); }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-muted);
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.4;
    }

    .empty-state h3 {
        font-family: var(--font-head);
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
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
        .mini-summary   { grid-template-columns: 1fr; }
        .page-header    { flex-direction: column; align-items: flex-start; gap: 1rem; }
        .header-actions { width: 100%; }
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
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/></svg>
                <?php endif; ?>
                <?= sanitizar($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="page-header anim">
            <div>
                <h1 class="page-title">Histórico de Movimentações</h1>
                <p class="page-subtitle">
                    <?= count($transacoes) ?> transaç<?= count($transacoes) === 1 ? 'ão registrada' : 'ões registradas' ?>
                </p>
            </div>
            <div class="header-actions">
                <a href="index.php" class="btn btn-ghost">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    Voltar
                </a>

                <?php if (!empty($transacoes)): ?>
                    <form action="" method="post" style="display:inline;" onsubmit="return confirm('Zerar todo o histórico?')">
                        <input type="hidden" name="acao" value="limpar">
                        <button type="submit" class="btn btn-danger">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                            Zerar
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="mini-summary anim anim-delay-1">
            <div class="mini-card">
                <div class="mini-icon mini-icon-green">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
                <div>
                    <div class="mini-value text-green"><?= formatarMoeda($receitas) ?></div>
                    <div class="mini-label">Total Receitas</div>
                </div>
            </div>

            <div class="mini-card">
                <div class="mini-icon mini-icon-red">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
                </div>
                <div>
                    <div class="mini-value text-red"><?= formatarMoeda($despesas) ?></div>
                    <div class="mini-label">Total Despesas</div>
                </div>
            </div>

            <div class="mini-card">
                <div class="mini-icon mini-icon-blue">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
                <div>
                    <div class="mini-value" style="color: <?= $saldo >= 0 ? 'var(--accent-blue)' : 'var(--accent-red)' ?>">
                        <?= ($saldo < 0 ? '-' : '') . formatarMoeda($saldo) ?>
                    </div>
                    <div class="mini-label">Saldo Atual</div>
                </div>
            </div>
        </div>

        <div class="table-card anim anim-delay-2">
            <?php if (empty($transacoes)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <h3>Nenhuma transação registrada</h3>
                    <p>Adicione receitas e despesas no dashboard para vê-las aqui.</p>
                    <a href="index.php" class="btn btn-primary" style="margin-top: 1.2rem;">
                        Ir para o Dashboard
                    </a>
                </div>

            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th style="text-align:right;">Valor</th>
                                <th>% das Despesas</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            foreach ($transacoesOrdenadas as $t):
                                $isReceita = $t['tipo'] === 'receita';
                                $percentual = $isReceita ? 0 : calcularPercentualDespesa($t['valor'], $despesas);
                            ?>
                            <tr>
                                
                                <td class="td-data"><?= sanitizar($t['data']) ?></td>

                                <td class="td-descricao" title="<?= sanitizar($t['descricao']) ?>">
                                    <?= sanitizar($t['descricao']) ?>
                                </td>

                                <td>
                                    <span class="badge <?= $isReceita ? 'badge-green' : 'badge-red' ?>">
                                        <?= $isReceita ? 'Receita' : 'Despesa' ?>
                                    </span>
                                </td>

                                <td class="td-valor" style="text-align:right;">
                                    <span class="<?= $isReceita ? 'text-green' : 'text-red' ?>">
                                        <?= $isReceita ? '+' : '-' ?> <?= formatarMoeda($t['valor']) ?>
                                    </span>
                                </td>

                                <td class="td-percentual">
                                    <?php if (!$isReceita && $despesas > 0): ?>
                                        <div class="percent-bar-wrapper">
                                            <div class="percent-bar">
                                                <div class="percent-fill" style="width: <?= min(100, $percentual) ?>%"></div>
                                            </div>
                                            <span><?= number_format($percentual, 1) ?>%</span>
                                        </div>
                                    <?php else: ?>
                                        <span style="color: var(--border)">—</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <form action="" method="post" style="display:inline;"
                                          onsubmit="return confirm('Remover esta transação?')">
                                        <input type="hidden" name="acao" value="remover">
                                        <input type="hidden" name="id" value="<?= sanitizar($t['id']) ?>">
                                        <button type="submit" class="btn-remove" title="Remover">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
