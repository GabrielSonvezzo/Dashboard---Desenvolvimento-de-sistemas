<?php


function formatarMoeda(float $valor): string {
    return 'R$ ' . number_format(abs($valor), 2, ',', '.');
}


function calcularReceitas(array $transacoes): float {
    $total = 0.0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'receita') {
            $total += $t['valor'];
        }
    }
    return $total;
}


function calcularDespesas(array $transacoes): float {
    $total = 0.0;
    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'despesa') {
            $total += $t['valor'];
        }
    }
    return $total;
}


function calcularSaldo(float $receitas, float $despesas): float {
    return $receitas - $despesas;
}


function calcularPercentualDespesa(float $valorDespesa, float $totalDespesas): float {
    if ($totalDespesas == 0) {
        return 0.0;
    }
    return ($valorDespesa / $totalDespesas) * 100;
}


function sanitizar(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}


function verificarAutenticacao(): void {
    if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
        header('Location: login.php');
        exit(); 
    }
}
