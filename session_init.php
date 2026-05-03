<?php

session_start();

$_SESSION['transacoes'] = $_SESSION['transacoes'] ?? [];
$_SESSION['usuario_logado'] = $_SESSION['usuario_logado'] ?? false;
$_SESSION['usuario_nome'] = $_SESSION['usuario_nome'] ?? '';
