<section class="cabecalho-pagina">
    <div>
        <h2>Frequência do aluno</h2>
        <p>Selecione um aluno para visualizar presença e faltas.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/reports/student-attendance')) ?>" class="formulario-padrao">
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
        <div class="vazio">Selecione um aluno para visualizar a frequência.</div>
    <?php elseif ($items === []): ?>
        <div class="vazio">Nenhum registro de frequência encontrado para este aluno.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Data da aula</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['turma_nome']) ?> - <?= e((string) $item['ano_letivo']) ?></td>
                        <td><?= e(format_date_br($item['data_aula'])) ?></td>
                        <td><span class="status"><?= $item['presente'] ? 'Presente' : 'Falta' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
