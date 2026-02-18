<?php

require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/model/UsuarioModel.php";

class UsuarioController{
    private $usuarioModel;

    public function __construct($pdo){
        $this->usuarioModel = new UsuarioModel($pdo);
}

public function listar(){
        $usuarios = $this->usuarioModel->buscarTodos();
       include_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/view/Usuario/listar.php";
       return;
    }

    public function buscarUsuario($id){
        $usuario = $this->usuarioModel->buscarUsuario($id);
        return $usuario;
    }

    public function cadastrar($nome, $email, $senha){
        return $this->usuarioModel->cadastrar($nome, $email, $senha);
    }
}

?>