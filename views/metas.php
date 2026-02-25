<?php
?>
<section class="section">
    <header class="section-header">
        <div>
            <h2>Metas financeiras</h2>
            <p class="section-subtitle">Defina objetivos e acompanhe seu progresso.</p>
        </div>
    </header>

    <div class="grid-2">
        <form method="post" class="card form-card" onsubmit="return validarMeta();">
            <h3><?php echo isset($meta_editar['id']) ? 'Editar meta' : 'Nova meta'; ?></h3>
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" value="<?php echo $meta_editar['id'] ?? ''; ?>">

            <label>Nome da meta
                <input type="text" name="nome" value="<?php echo $meta_editar['nome'] ?? ''; ?>" required>
            </label>

            <div class="linha">
                <label>Valor objetivo
                    <input type="number" step="0.01" name="valor_objetivo" value="<?php echo $meta_editar['valor_objetivo'] ?? '0.00'; ?>" required>
                </label>

                <label>Valor atual
                    <input type="number" step="0.01" name="valor_atual" value="<?php echo $meta_editar['valor_atual'] ?? '0.00'; ?>" required>
                </label>
            </div>

            <label>Data limite
                <input type="date" name="data_limite" value="<?php echo $meta_editar['data_limite'] ?? ''; ?>">
            </label>

            <div class="form-actions">
                <button type="submit">Salvar</button>
                <a href="index.php?page=metas" class="btn-secondary">Limpar</a>
            </div>
        </form>

        <div class="card">
            <h3>Lista de metas</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Meta</th>
                            <th>Progresso</th>
                            <th>Data limite</th>
                            <th class="col-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($metas)): ?>
                        <tr>
                            <td colspan="4" class="text-center">Nenhuma meta cadastrada.</td>
                        </tr>
                    <?php else: ?>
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
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($m['nome']); ?></strong><br>
                                    <small>
                                        Objetivo: R$ <?php echo number_format($m['valor_objetivo'], 2, ',', '.'); ?> •
                                        Atual: R$ <?php echo number_format($m['valor_atual'], 2, ',', '.'); ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $progresso; ?>%;"></div>
                                    </div>
                                    <small><?php echo number_format($progresso, 1, ',', '.'); ?>% concluído</small>
                                </td>
                                <td>
                                    <?php if ($dias_restantes !== null): ?>
                                        <?php echo date('d/m/Y', strtotime($m['data_limite'])); ?><br>
                                        <small>
                                            <?php if ($dias_restantes >= 0): ?>
                                                Restam <?php echo $dias_restantes; ?> dia(s)
                                            <?php else: ?>
                                                Venceu há <?php echo abs($dias_restantes); ?> dia(s)
                                            <?php endif; ?>
                                        </small>
                                    <?php else: ?>
                                        <small>Sem data limite</small>
                                    <?php endif; ?>
                                </td>
                                <td class="col-center">
                                    <a href="index.php?page=metas&editar=<?php echo $m['id']; ?>" class="link-inline">Editar</a>
                                    <span>•</span>
                                    <a href="index.php?page=metas&excluir=<?php echo $m['id']; ?>" class="link-inline link-danger" onclick="return confirmarExclusao();">Excluir</a>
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
