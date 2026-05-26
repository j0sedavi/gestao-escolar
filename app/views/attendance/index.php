<section class="cabecalho-pagina">
    <div>
        <h2>Frequência</h2>
        <p>Registro e consulta de presença ou falta dos alunos.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/attendance/create')) ?>" class="botao botao-primario">Registrar frequência</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/attendance')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="student_id">Aluno</label>
                <select id="student_id" name="student_id">
                    <option value="">Todos</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= selected((string) $studentId, (string) $student['id']) ?>>
                            <?= e($student['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-formulario">
                <label for="class_id">Turma</label>
                <select id="class_id" name="class_id">
                    <option value="">Todas</option>
                    <?php foreach ($classes as $classroom): ?>
                        <option value="<?= e((string) $classroom['id']) ?>" <?= selected((string) $classId, (string) $classroom['id']) ?>>
                            <?= e($classroom['nome']) ?> - <?= e((string) $classroom['ano_letivo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Filtrar</button>
            <a href="<?= e(base_url('/attendance')) ?>" class="botao botao-secundario">Limpar</a>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($records === []): ?>
        <div class="vazio">Nenhum registro de frequência encontrado.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Turma</th>
                    <th>Data da aula</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['aluno_nome']) ?></td>
                        <td><?= e($record['turma_nome']) ?> - <?= e((string) $record['ano_letivo']) ?></td>
                        <td><?= e(format_date_br($record['data_aula'])) ?></td>
                        <td><span class="status"><?= $record['presente'] ? 'Presente' : 'Falta' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
