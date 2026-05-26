<section class="cabecalho-pagina">
    <div>
        <h2>Lista de alunos por turma</h2>
        <p>Selecione uma turma para visualizar os alunos ativos.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/reports/class-students')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario">
                <label for="class_id">Turma</label>
                <select id="class_id" name="class_id">
                    <option value="">Selecione</option>
                    <?php foreach ($classes as $classroom): ?>
                        <option value="<?= e((string) $classroom['id']) ?>" <?= selected((string) $classId, (string) $classroom['id']) ?>>
                            <?= e($classroom['nome']) ?> - <?= e((string) $classroom['ano_letivo']) ?>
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
    <?php if ($classId === null): ?>
        <div class="vazio">Selecione uma turma para visualizar o relatório.</div>
    <?php elseif ($items === []): ?>
        <div class="vazio">Nenhum aluno ativo encontrado para esta turma.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>CPF</th>
                    <th>Data da matrícula</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['aluno_nome']) ?></td>
                        <td><?= e($item['aluno_cpf']) ?></td>
                        <td><?= e(format_date_br($item['data_matricula'])) ?></td>
                        <td><span class="status"><?= e(ucfirst($item['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
