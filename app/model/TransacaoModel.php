<?php

class TransacaoModel {

    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar($usuario_id) {
        $stmt = $this->pdo->prepare("
            SELECT t.*, c.nome AS categoria
            FROM transacoes t
            JOIN categorias c ON t.categoria_id = c.id
            WHERE t.usuario_id = ?
            ORDER BY t.data DESC
        ");
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cadastrar($usuario_id, $categoria_id, $tipo, $descricao, $valor, $data) {
        $sql = "INSERT INTO transacoes 
                (usuario_id, categoria_id, tipo, descricao, valor, data)
                VALUES (:usuario_id, :categoria_id, :tipo, :descricao, :valor, :data)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':usuario_id' => $usuario_id,
            ':categoria_id' => $categoria_id,
            ':tipo' => $tipo,
            ':descricao' => $descricao,
            ':valor' => $valor,
            ':data' => $data
        ]);
    }

    public function deletar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM transacoes WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function buscar($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM transacoes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
