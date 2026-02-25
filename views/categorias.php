<?php
?>
<section class="section">
    <header class="section-header">
        <div>
            <h2>Categorias</h2>
            <p class="section-subtitle">Organize seus tipos de receitas e despesas.</p>
        </div>
    </header>

    <div class="grid-2">
        <form method="post" class="card form-card" onsubmit="return validarCategoria();">
            <h3><?php echo isset($categoria_editar['id']) ? 'Editar categoria' : 'Nova categoria'; ?></h3>
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" value="<?php echo $categoria_editar['id'] ?? ''; ?>">

            <label>Nome da categoria
                <input type="text" name="nome" value="<?php echo $categoria_editar['nome'] ?? ''; ?>" required>
            </label>

            <label>Tipo
                <select name="tipo">
                    <option value="R" <?php echo (isset($categoria_editar['tipo']) && $categoria_editar['tipo'] === 'R') ? 'selected' : ''; ?>>Receita</option>
                    <option value="D" <?php echo (isset($categoria_editar['tipo']) && $categoria_editar['tipo'] === 'D') ? 'selected' : ''; ?>>Despesa</option>
                </select>
            </label>

            <div class="form-actions">
                <button type="submit">Salvar</button>
                <a href="index.php?page=categorias" class="btn-secondary">Cancelar</a>
            </div>
        </form>

        <div class="card">
            <h3>Lista de categorias</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th class="col-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($categorias)): ?>
                        <tr>
                            <td colspan="3" class="text-center">Nenhuma categoria cadastrada.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categorias as $c): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['nome']); ?></td>
                                <td>
                                    <span class="badge <?php echo $c['tipo'] === 'R' ? 'badge-receita' : 'badge-despesa'; ?>">
                                        <?php echo $c['tipo'] === 'R' ? 'Receita' : 'Despesa'; ?>
                                    </span>
                                </td>
                                <td class="col-center">
                                    <a href="index.php?page=categorias&editar=<?php echo $c['id']; ?>" class="link-inline">Editar</a>
                                    <span>•</span>
                                    <a href="index.php?page=categorias&excluir=<?php echo $c['id']; ?>" class="link-inline link-danger" onclick="return confirmarExclusao();">Excluir</a>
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
