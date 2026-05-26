<section class="cabecalho-pagina">
    <div>
        <h2>Boletim do aluno</h2>
        <p>Selecione um aluno para visualizar suas notas.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/reports/student-report-card')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="student_id">Aluno</label>
                <select id="student_id" name="student_id">
                    <option value="">Selecione</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= e((string) $student['id']) ?>" <?= selected((string) $studentId, (string) $student['id']) ?>>
                            <?= e($student['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Gerar</button>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($studentId === null): ?>
        <div class="vazio">Selecione um aluno para visualizar o boletim.</div>
    <?php elseif ($items === []): ?>
        <div class="vazio">Nenhum registro de nota encontrado para este aluno.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Disciplina</th>
                    <th>Nota 1</th>
                    <th>Nota 2</th>
                    <th>Nota 3</th>
                    <th>Nota 4</th>
                    <th>Média</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['turma_nome']) ?> - <?= e((string) $item['ano_letivo']) ?></td>
                        <td><?= e($item['disciplina']) ?></td>
                        <td><?= e(format_decimal($item['nota_1'])) ?></td>
                        <td><?= e(format_decimal($item['nota_2'])) ?></td>
                        <td><?= e(format_decimal($item['nota_3'])) ?></td>
                        <td><?= e(format_decimal($item['nota_4'])) ?></td>
                        <td><?= e(format_decimal($item['media'])) ?></td>
                        <td><span class="status"><?= e($item['situacao']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
