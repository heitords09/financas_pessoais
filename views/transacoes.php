<?php
// views/transacoes.php
?>
<section class="section">
    <header class="section-header">
        <div>
            <h2>Transações</h2>
            <p class="section-subtitle">Registre suas receitas e despesas do dia a dia.</p>
        </div>
    </header>

    <div class="grid-2">
        <form method="post" class="card form-card" onsubmit="return validarTransacao();">
            <h3><?php echo isset($transacao_editar['id']) ? 'Editar transação' : 'Nova transação'; ?></h3>
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" value="<?php echo $transacao_editar['id'] ?? ''; ?>">

            <div class="linha">
                <label>Tipo
                    <select name="tipo">
                        <option value="R"
                            <?php echo (isset($transacao_editar['tipo']) && $transacao_editar['tipo'] === 'R') ? 'selected' : ''; ?>>
                            Receita</option>
                        <option value="D"
                            <?php echo (isset($transacao_editar['tipo']) && $transacao_editar['tipo'] === 'D') ? 'selected' : ''; ?>>
                            Despesa</option>
                    </select>
                </label>

                <label>Data
                    <input type="date" name="data" value="<?php echo $transacao_editar['data'] ?? date('Y-m-d'); ?>"
                        required>
                </label>
            </div>

            <label>Categoria
                <select name="categoria_id" required>
                    <option value="">Selecione...</option>
                    <?php foreach ($categorias as $c): ?>
                    <option value="<?php echo $c['id']; ?>"
                        <?php if (isset($transacao_editar['categoria_id']) && $transacao_editar['categoria_id'] == $c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['nome']); ?> (<?php echo $c['tipo'] === 'R' ? 'R' : 'D'; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Descrição
                <input type="text" name="descricao" value="<?php echo $transacao_editar['descricao'] ?? ''; ?>"
                    required>
            </label>

            <label>Valor
                <input type="number" step="0.01" name="valor"
                    value="<?php echo $transacao_editar['valor'] ?? '0.00'; ?>" required>
            </label>

            <div class="form-actions">
                <button type="submit">Salvar</button>
                <a href="index.php?page=transacoes" class="btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="card">
            <header class="sub-section-header">
                <h3>Filtrar por mês</h3>
            </header>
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

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Tipo</th>
                            <th>Descrição</th>
                            <th>Categoria</th>
                            <th class="col-right">Valor</th>
                            <th class="col-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transacoes)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Nenhuma transação encontrada para o período selecionado.
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($transacoes as $t): ?>
                        <?php $classeTipo = $t['tipo'] === 'R' ? 'linha-receita' : 'linha-despesa'; ?>
                        <tr class="<?php echo $classeTipo; ?>">
                            <td><?php echo date('d/m/Y', strtotime($t['data'])); ?></td>
                            <td>
                                <span
                                    class="badge <?php echo $t['tipo'] === 'R' ? 'badge-receita' : 'badge-despesa'; ?>">
                                    <?php echo $t['tipo'] === 'R' ? 'Receita' : 'Despesa'; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($t['descricao']); ?></td>
                            <td><?php echo htmlspecialchars($t['categoria_nome']); ?></td>
                            <td class="col-right">R$ <?php echo number_format($t['valor'], 2, ',', '.'); ?></td>
                            <td class="col-center">
                                <a href="index.php?page=transacoes&editar=<?php echo $t['id']; ?>"
                                    class="link-inline">Editar</a>
                                <span>•</span>
                                <a href="index.php?page=transacoes&excluir=<?php echo $t['id']; ?>"
                                    class="link-inline link-danger" onclick="return confirmarExclusao();">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>