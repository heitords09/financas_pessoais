<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/transacaoController.php';
require_once __DIR__ . '/controllers/categoriaController.php';
require_once __DIR__ . '/controllers/metaController.php';

$transacaoController = new TransacaoController($pdo);
$categoriaController = new CategoriaController($pdo);
$metaController = new MetaController($pdo);

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

$ano = isset($_GET['ano']) ? (int)$_GET['ano'] : (int)date('Y');
$mes = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('m');

include __DIR__ . '/views/header.php';

switch ($page) {
    case 'categorias':
        $categoria_editar = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'salvar') {
            $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
            $nome = trim($_POST['nome']);
            $tipo = $_POST['tipo'] === 'R' ? 'R' : 'D';
            $categoriaController->salvar($nome, $tipo, $id);
        }

        if (isset($_GET['excluir'])) {
            $categoriaController->excluir((int)$_GET['excluir']);
        }

        if (isset($_GET['editar'])) {
            $categoria_editar = $categoriaController->buscarPorId((int)$_GET['editar']);
        }

        $categorias = $categoriaController->listar();
        include __DIR__ . '/views/categorias.php';
        break;

    case 'transacoes':
        $transacao_editar = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'salvar') {
            $dados = [
                'id' => !empty($_POST['id']) ? (int)$_POST['id'] : null,
                'tipo' => $_POST['tipo'] === 'R' ? 'R' : 'D',
                'descricao' => trim($_POST['descricao']),
                'valor' => (float)$_POST['valor'],
                'data' => $_POST['data'],
                'categoria_id' => (int)$_POST['categoria_id']
            ];
            $transacaoController->salvar($dados);
        }

        if (isset($_GET['excluir'])) {
            $transacaoController->excluir((int)$_GET['excluir']);
        }

        if (isset($_GET['editar'])) {
            $transacao_editar = $transacaoController->buscarPorId((int)$_GET['editar']);
        }

        $categorias = $categoriaController->listar();
        $transacoes = $transacaoController->listarPorMes($ano, $mes);

        include __DIR__ . '/views/transacoes.php';
        break;

    case 'metas':
        $meta_editar = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'salvar') {
            $dados = [
                'id' => !empty($_POST['id']) ? (int)$_POST['id'] : null,
                'nome' => trim($_POST['nome']),
                'valor_objetivo' => (float)$_POST['valor_objetivo'],
                'valor_atual' => (float)$_POST['valor_atual'],
                'data_limite' => $_POST['data_limite']
            ];
            $metaController->salvar($dados);
        }

        if (isset($_GET['excluir'])) {
            $metaController->excluir((int)$_GET['excluir']);
        }

        if (isset($_GET['editar'])) {
            $meta_editar = $metaController->buscarPorId((int)$_GET['editar']);
        }

        $metas = $metaController->listar();
        include __DIR__ . '/views/metas.php';
        break;

    case 'home':
    default:
        $resumo = $transacaoController->resumoMensal($ano, $mes);
        $transacoes = $transacaoController->listarPorMes($ano, $mes);
        // pega metas para painel
        $metas_dashboard = $metaController->listar();
        include __DIR__ . '/views/home.php';
        break;
}

include __DIR__ . '/views/footer.php';
