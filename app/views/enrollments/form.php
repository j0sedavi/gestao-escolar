<section class="cabecalho-pagina">
    <div>
        <h2>Nova matrícula</h2>
        <p>Vincule um aluno a uma turma.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/enrollments')) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="post" action="<?= e(base_url($formAction)) ?>" class="formulario-padrao">
        <?= csrf_field() ?>

        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="aluno_id">Aluno</label>
                <select id="aluno_id" name="aluno_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= selected(old('aluno_id'), (string) $student['id']) ?>>
                            <?= e($student['nome']) ?> - <?= e($student['cpf']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="turma_id">Turma</label>
                <select id="turma_id" name="turma_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($classes as $classroom): ?>
                        <option value="<?= e((string) $classroom['id']) ?>" <?= selected(old('turma_id'), (string) $classroom['id']) ?>>
                            <?= e($classroom['nome']) ?> - <?= e((string) $classroom['ano_letivo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="data_matricula">Data da matrícula</label>
                <input type="date" id="data_matricula" name="data_matricula" value="<?= e((string) old('data_matricula', date('Y-m-d'))) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="ativa" <?= selected(old('status', 'ativa'), 'ativa') ?>>Ativa</option>
                    <option value="cancelada" <?= selected(old('status', 'ativa'), 'cancelada') ?>>Cancelada</option>
                </select>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Salvar</button>
            <a href="<?= e(base_url('/enrollments')) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>
