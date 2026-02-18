<?php
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/db/database.php";
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/controller/TransacaoController.php";

session_start();
$usuario_id = $_SESSION['usuario_id'] ?? 1;

$controller = new TransacaoController($pdo);

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $categoria_id = $_POST['categoria_id'];
    $tipo = $_POST['tipo'];
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $data = $_POST['data'];

    $controller->cadastrar($usuario_id, $categoria_id, $tipo, $descricao, $valor, $data);

    header("Location: listar.php");
    exit;
}
?>

<h2>Nova Transação</h2>

<form method="POST">

    <label>Categoria ID:</label>
    <input type="number" name="categoria_id" required><br><br>

    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="receita">Receita</option>
        <option value="despesa">Despesa</option>
    </select><br><br>

    <label>Descrição:</label>
    <input type="text" name="descricao" required><br><br>

    <label>Valor:</label>
    <input type="number" step="0.01" name="valor" required><br><br>

    <label>Data:</label>
    <input type="date" name="data" required><br><br>

    <button type="submit">Salvar</button>

</form>
