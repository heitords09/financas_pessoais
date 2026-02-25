<?php
//controllers/ salvar, editar, excluir categorias
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listar() {
        $stmt = $this->pdo->query('SELECT * FROM categorias ORDER BY tipo, nome');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvar($nome, $tipo, $id = null) {
        if ($id) {
            $sql = 'UPDATE categorias SET nome = ?, tipo = ? WHERE id = ?';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nome, $tipo, $id]);
        } else {
            $sql = 'INSERT INTO categorias (nome, tipo) VALUES (?, ?)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nome, $tipo]);
        }
    }

    public function excluir($id) {
        $sql = 'DELETE FROM transacoes WHERE categoria_id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        $sql = 'DELETE FROM categorias WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id) {
        $sql = 'SELECT * FROM categorias WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
