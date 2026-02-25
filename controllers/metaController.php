<?php
//controllers/ salvar, editar, excluir metas
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Meta.php';

class MetaController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        $sql = 'SELECT * FROM metas WHERE usuario_id = 1 ORDER BY data_limite IS NULL, data_limite';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvar($dados) {
        if (!empty($dados['id'])) {
            $sql = "UPDATE metas 
                    SET nome = ?, valor_objetivo = ?, valor_atual = ?, data_limite = ?
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $dados['nome'],
                $dados['valor_objetivo'],
                $dados['valor_atual'],
                $dados['data_limite'],
                $dados['id']
            ]);
        } else {
            $sql = "INSERT INTO metas (usuario_id, nome, valor_objetivo, valor_atual, data_limite)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                1,
                $dados['nome'],
                $dados['valor_objetivo'],
                $dados['valor_atual'],
                $dados['data_limite']
            ]);
        }
    }

    public function excluir($id) {
        $sql = 'DELETE FROM metas WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id) {
        $sql = 'SELECT * FROM metas WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
