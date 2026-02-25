<?php
// controllers/ salvar, editar, excluir transacoes
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Transacao.php';

class TransacaoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorMes($ano, $mes) {
        $sql = "SELECT t.*, c.nome AS categoria_nome, c.tipo AS categoria_tipo
                FROM transacoes t
                LEFT JOIN categorias c ON t.categoria_id = c.id
                WHERE YEAR(t.data) = ? AND MONTH(t.data) = ?
                ORDER BY t.data DESC, t.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ano, $mes]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvar($dados) {
        if (!empty($dados['id'])) {
            $sql = "UPDATE transacoes 
                    SET tipo = ?, descricao = ?, valor = ?, data = ?, categoria_id = ?
                    WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $dados['tipo'],
                $dados['descricao'],
                $dados['valor'],
                $dados['data'],
                $dados['categoria_id'],
                $dados['id']
            ]);
        } else {
            $sql = "INSERT INTO transacoes (usuario_id, tipo, descricao, valor, data, categoria_id)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                1, // usuário fixo para simplificar
                $dados['tipo'],
                $dados['descricao'],
                $dados['valor'],
                $dados['data'],
                $dados['categoria_id']
            ]);
        }
    }

    public function excluir($id) {
        $sql = 'DELETE FROM transacoes WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function buscarPorId($id) {
        $sql = 'SELECT * FROM transacoes WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function resumoMensal($ano, $mes) {
        $sql = "SELECT 
                    SUM(CASE WHEN tipo = 'R' THEN valor ELSE 0 END) AS total_receitas,
                    SUM(CASE WHEN tipo = 'D' THEN valor ELSE 0 END) AS total_despesas
                FROM transacoes
                WHERE YEAR(data) = ? AND MONTH(data) = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ano, $mes]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $total_receitas = $row['total_receitas'] ?? 0;
        $total_despesas = $row['total_despesas'] ?? 0;
        $saldo = $total_receitas - $total_despesas;

        return [
            'receitas' => $total_receitas,
            'despesas' => $total_despesas,
            'saldo' => $saldo
        ];
    }
}
