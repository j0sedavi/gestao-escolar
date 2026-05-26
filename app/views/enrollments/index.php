<section class="cabecalho-pagina">
    <div>
        <h2>Matrículas</h2>
        <p>Controle de vínculos entre alunos e turmas.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/enrollments/create')) ?>" class="botao botao-primario">Matricular aluno</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/enrollments')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="student_id">Filtrar por aluno</label>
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
                <label for="class_id">Filtrar por turma</label>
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
            <a href="<?= e(base_url('/enrollments')) ?>" class="botao botao-secundario">Limpar</a>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($enrollments === []): ?>
        <div class="vazio">Nenhuma matrícula encontrada.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>CPF</th>
                    <th>Turma</th>
                    <th>Data da matrícula</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enrollments as $enrollment): ?>
                    <tr>
                        <td><?= e($enrollment['aluno_nome']) ?></td>
                        <td><?= e($enrollment['aluno_cpf']) ?></td>
                        <td><?= e($enrollment['turma_nome']) ?> - <?= e((string) $enrollment['ano_letivo']) ?></td>
                        <td><?= e(format_date_br($enrollment['data_matricula'])) ?></td>
                        <td><span class="status"><?= e(ucfirst($enrollment['status'])) ?></span></td>
                        <td>
                            <?php if ($enrollment['status'] === 'ativa'): ?>
                                <form method="post" action="<?= e(base_url('/enrollments/' . $enrollment['id'] . '/cancel')) ?>" data-confirm="Deseja cancelar esta matrícula?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="botao botao-perigo">Cancelar</button>
                                </form>
                            <?php else: ?>
                                <span class="status">Cancelada</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
