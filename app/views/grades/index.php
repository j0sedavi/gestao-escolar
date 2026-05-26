<section class="cabecalho-pagina">
    <div>
        <h2>Notas</h2>
        <p>Lançamento e consulta de notas dos alunos.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/grades/create')) ?>" class="botao botao-primario">Lançar notas</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/grades')) ?>" class="formulario-padrao">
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
            <a href="<?= e(base_url('/grades')) ?>" class="botao botao-secundario">Limpar</a>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($grades === []): ?>
        <div class="vazio">Nenhum lançamento de notas encontrado.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Turma</th>
                    <th>Disciplina</th>
                    <th>Média</th>
                    <th>Situação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?= e($grade['aluno_nome']) ?></td>
                        <td><?= e($grade['turma_nome']) ?> - <?= e((string) $grade['ano_letivo']) ?></td>
                        <td><?= e($grade['disciplina']) ?></td>
                        <td><?= e(format_decimal($grade['media'])) ?></td>
                        <td><span class="status"><?= e($grade['situacao']) ?></span></td>
                        <td>
                            <div class="linha-acoes">
                                <a href="<?= e(base_url('/grades/' . $grade['id'] . '/edit')) ?>" class="botao">Editar</a>
                                <a href="<?= e(base_url('/reports/student-report-card?student_id=' . $grade['aluno_id'])) ?>" class="botao botao-secundario">Boletim</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
