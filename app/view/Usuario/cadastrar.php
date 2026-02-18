<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome">

        <label for="email">Email:</label>
        <input type="email" name="email">

        <label for="senha">Senha:</label>
        <input type="password" name="senha">

        <input type="submit">
    </form>
</body>
</html>

<?php 

require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/db/database.php";
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/controller/UsuarioController.php";

$usuarioController = new UsuarioController($pdo);

if($_SERVER['REQUEST_METHOD'] == 'POST'){

  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = $_POST['senha'];

  $usuarioController->cadastrar($nome,$email,$senha);

}

?>