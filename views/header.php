<?php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finanças Pessoais</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-left">
        <div>
            <h1>Finanças Pessoais</h1>
        </div>
    </div>
    <nav class="topbar-nav">
        <?php $current = isset($page) ? $page : 'home'; ?>
        <a href="index.php" class="<?php echo $current === 'home' ? 'active' : ''; ?>">Dashboard</a>
        <a href="index.php?page=transacoes" class="<?php echo $current === 'transacoes' ? 'active' : ''; ?>">Transações</a>
        <a href="index.php?page=categorias" class="<?php echo $current === 'categorias' ? 'active' : ''; ?>">Categorias</a>
        <a href="index.php?page=metas" class="<?php echo $current === 'metas' ? 'active' : ''; ?>">Metas</a>
    </nav>
</header>
<main class="container">
