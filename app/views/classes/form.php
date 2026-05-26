<?php
$classroomData = $classroom ?? [];
$isEditing = $classroom !== null;
?>
<section class="cabecalho-pagina">
    <div>
        <h2><?= $isEditing ? 'Editar turma' : 'Cadastrar turma' ?></h2>
        <p>Informe os dados básicos da turma.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/classes')) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="post" action="<?= e(base_url($formAction)) ?>" class="formulario-padrao">
        <?= csrf_field() ?>
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= e((string) $classroomData['id']) ?>">
        <?php endif; ?>

        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="nome">Nome da turma</label>
                <input type="text" id="nome" name="nome" value="<?= e((string) old('nome', $classroomData['nome'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="ano_letivo">Ano letivo</label>
                <input type="number" id="ano_letivo" name="ano_letivo" min="2000" max="2100" value="<?= e((string) old('ano_letivo', $classroomData['ano_letivo'] ?? date('Y'))) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="turno">Turno</label>
                <select id="turno" name="turno">
                    <option value="manha" <?= selected(old('turno', $classroomData['turno'] ?? 'manha'), 'manha') ?>>Manhã</option>
                    <option value="tarde" <?= selected(old('turno', $classroomData['turno'] ?? 'manha'), 'tarde') ?>>Tarde</option>
                    <option value="noite" <?= selected(old('turno', $classroomData['turno'] ?? 'manha'), 'noite') ?>>Noite</option>
                    <option value="integral" <?= selected(old('turno', $classroomData['turno'] ?? 'manha'), 'integral') ?>>Integral</option>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="sala">Sala</label>
                <input type="text" id="sala" name="sala" value="<?= e((string) old('sala', $classroomData['sala'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="ativa" <?= selected(old('status', $classroomData['status'] ?? 'ativa'), 'ativa') ?>>Ativa</option>
                    <option value="inativa" <?= selected(old('status', $classroomData['status'] ?? 'ativa'), 'inativa') ?>>Inativa</option>
                </select>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Salvar</button>
            <a href="<?= e(base_url('/classes')) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>
