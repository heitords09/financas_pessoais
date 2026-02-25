<?php
?>
<section class="section">
    <header class="section-header">
        <div>
            <h2>Resumo do mês</h2>
            <p class="section-subtitle">Acompanhe rapidamente como está o seu mês atual.</p>
        </div>
        <form method="get" class="filter-form">
    <input type="hidden" name="page" value="home">

    <div class="filter-row">
        <label>
            Ano
            <input type="number" name="ano" value="<?php echo $ano; ?>">
        </label>
        <label>
            Mês
            <input type="number" name="mes" min="1" max="12" value="<?php echo $mes; ?>">
        </label>
    </div>

    <button type="submit">Atualizar</button>
</form>
    </header>

    <?php
        $saldo = $resumo['saldo'];
        $alertas = [];

        if ($resumo['despesas'] > $resumo['receitas']) {
            $alertas[] = "Suas despesas estão maiores que suas receitas neste mês. Reveja seus gastos!";
        }

        if ($saldo < 0) {
            $alertas[] = "Você está com saldo negativo. Tenha atenção para não se endividar.";
        }
    ?>

    <?php if (!empty($alertas)): ?>
        <div class="alert-list">
            <?php foreach ($alertas as $msg): ?>
                <div class="alert alert-warning">
                    <span>⚠️</span>
                    <p><?php echo htmlspecialchars($msg); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="cards" data-saldo="<?php echo $saldo; ?>">
        <div class="card card-resumo card-receita">
            <span class="card-label">Receitas</span>
            <div class="card-value">
                <span>R$ <?php echo number_format($resumo['receitas'], 2, ',', '.'); ?></span>
                <small>Entradas do mês</small>
            </div>
        </div>
        <div class="card card-resumo card-despesa">
            <span class="card-label">Despesas</span>
            <div class="card-value">
                <span>R$ <?php echo number_format($resumo['despesas'], 2, ',', '.'); ?></span>
                <small>Saídas do mês</small>
            </div>
        </div>
        <div class="card card-resumo card-saldo">
            <span class="card-label">Saldo</span>
            <div class="card-value" id="saldoValor">
                <span>R$ <?php echo number_format($saldo, 2, ',', '.'); ?></span>
                <small>Resultado do mês</small>
            </div>
        </div>
    </div>

    <section class="sub-section">
        <header class="sub-section-header">
            <h3>Transações recentes</h3>
            <a href="index.php?page=transacoes" class="link-inline">Ver todas</a>
        </header>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th class="col-right">Valor</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($transacoes)): ?>
                    <tr>
                        <td colspan="5" class="text-center">Nenhuma transação cadastrada para este mês.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transacoes as $t): ?>
                        <?php $classeTipo = $t['tipo'] === 'R' ? 'linha-receita' : 'linha-despesa'; ?>
                        <tr class="<?php echo $classeTipo; ?>">
                            <td><?php echo date('d/m/Y', strtotime($t['data'])); ?></td>
                            <td><?php echo $t['tipo'] === 'R' ? 'Receita' : 'Despesa'; ?></td>
                            <td><?php echo htmlspecialchars($t['descricao']); ?></td>
                            <td><?php echo htmlspecialchars($t['categoria_nome']); ?></td>
                            <td class="col-right">R$ <?php echo number_format($t['valor'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="sub-section">
        <header class="sub-section-header">
            <h3>Visão rápida de metas</h3>
            <a href="index.php?page=metas" class="link-inline">Gerenciar metas</a>
        </header>
        <?php
            $metas = isset($metas_dashboard) ? $metas_dashboard : [];
        ?>
        <?php if (empty($metas)): ?>
            <p class="text-muted">Você ainda não cadastrou metas financeiras.</p>
        <?php else: ?>
            <div class="metas-grid">
                <?php foreach ($metas as $m): ?>
                    <?php
                        $progresso = 0;
                        if ($m['valor_objetivo'] > 0) {
                            $progresso = ($m['valor_atual'] / $m['valor_objetivo']) * 100;
                        }
                        $progresso = min(100, max(0, $progresso));

                        $dias_restantes = null;
                        if (!empty($m['data_limite'])) {
                            $data_limite = new DateTime($m['data_limite']);
                            $hoje = new DateTime();
                            $diff = $hoje->diff($data_limite);
                            $dias_restantes = (int)$diff->format('%r%a');
                        }

                        $meta_alerta = "";
                        if ($dias_restantes !== null && $dias_restantes <= 30 && $progresso < 100) {
                            $meta_alerta = "Meta próxima do vencimento!";
                        }
                    ?>
                    <article class="card meta-card">
                        <h4><?php echo htmlspecialchars($m['nome']); ?></h4>
                        <p class="meta-valores">
                            Objetivo: <strong>R$ <?php echo number_format($m['valor_objetivo'], 2, ',', '.'); ?></strong><br>
                            Atual: <strong>R$ <?php echo number_format($m['valor_atual'], 2, ',', '.'); ?></strong>
                        </p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $progresso; ?>%;"></div>
                        </div>
                        <p class="meta-progresso"><?php echo number_format($progresso, 1, ',', '.'); ?>% concluído</p>
                        <p class="meta-data">
                            <?php if ($dias_restantes !== null): ?>
                                Data limite: <?php echo date('d/m/Y', strtotime($m['data_limite'])); ?><br>
                                <?php if ($dias_restantes >= 0): ?>
                                    Restam <?php echo $dias_restantes; ?> dia(s)
                                <?php else: ?>
                                    Venceu há <?php echo abs($dias_restantes); ?> dia(s)
                                <?php endif; ?>
                            <?php else: ?>
                                Sem data limite definida
                            <?php endif; ?>
                        </p>
                        <?php if ($meta_alerta): ?>
                            <p class="meta-alerta">⚠️ <?php echo $meta_alerta; ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</section>
