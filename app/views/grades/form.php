<?php
$gradeData = $grade ?? [];
$isEditing = $grade !== null;
?>
<section class="cabecalho-pagina">
    <div>
        <h2><?= $isEditing ? 'Editar notas' : 'Lançar notas' ?></h2>
        <p>Informe as notas do aluno e o sistema calculará média e situação automaticamente.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/grades')) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="post" action="<?= e(base_url($formAction)) ?>" class="formulario-padrao">
        <?= csrf_field() ?>
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= e((string) $gradeData['id']) ?>">
        <?php endif; ?>

        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="aluno_id">Aluno</label>
                <select id="aluno_id" name="aluno_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= selected(old('aluno_id', $gradeData['aluno_id'] ?? ''), (string) $student['id']) ?>>
                            <?= e($student['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="turma_id">Turma</label>
                <select id="turma_id" name="turma_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($classes as $classroom): ?>
                        <option value="<?= e((string) $classroom['id']) ?>" <?= selected(old('turma_id', $gradeData['turma_id'] ?? ''), (string) $classroom['id']) ?>>
                            <?= e($classroom['nome']) ?> - <?= e((string) $classroom['ano_letivo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario campo-largo">
                <label for="disciplina">Disciplina</label>
                <input type="text" id="disciplina" name="disciplina" value="<?= e((string) old('disciplina', $gradeData['disciplina'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="nota_1">Nota 1</label>
                <input type="number" id="nota_1" name="nota_1" min="0" max="10" step="0.01" value="<?= e((string) old('nota_1', $gradeData['nota_1'] ?? '0')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="nota_2">Nota 2</label>
                <input type="number" id="nota_2" name="nota_2" min="0" max="10" step="0.01" value="<?= e((string) old('nota_2', $gradeData['nota_2'] ?? '0')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="nota_3">Nota 3</label>
                <input type="number" id="nota_3" name="nota_3" min="0" max="10" step="0.01" value="<?= e((string) old('nota_3', $gradeData['nota_3'] ?? '0')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="nota_4">Nota 4</label>
                <input type="number" id="nota_4" name="nota_4" min="0" max="10" step="0.01" value="<?= e((string) old('nota_4', $gradeData['nota_4'] ?? '0')) ?>" required>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Salvar</button>
            <a href="<?= e(base_url('/grades')) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>
