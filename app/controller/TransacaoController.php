<?php
require_once "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/model/TransacaoModel.php";

class TransacaoController {

    private $transacaomodel;

    public function __construct($pdo) {
        $this->transacaomodel = new TransacaoModel($pdo);
    }

    public function listar($usuario_id) {
        $transacoes = $this->transacaomodel->listar($usuario_id);
        include "C:/Turma2/xampp/htdocs/projetos/sistema-de-controle-financeiro/app/view/Transacao/listar.php";
    }

    public function cadastrar($usuario_id, $categoria_id, $tipo, $descricao, $valor, $data) {
        return $this->transacaomodel->cadastrar($usuario_id, $categoria_id, $tipo, $descricao, $valor, $data);
    }

    public function deletar($id) {
        return $this->transacaomodel->deletar($id);
    }
}
