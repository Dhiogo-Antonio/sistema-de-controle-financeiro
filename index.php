<?php 
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/db/database.php";
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/controller/UsuarioController.php";
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/controller/TransacaoController.php";

$stmt = $pdo->prepare('SELECT * FROM usuarios');
$stmt->execute([]);

$stmt = $pdo->prepare('SELECT * FROM transacoes');
$stmt->execute([]);

$usuarioController = new UsuarioController($pdo);
$transacaoController = new TransacaoController($pdo);

$usuarios = $usuarioController->listar();
$transacoes = $transacaoController->listar($usuario_id);
?>