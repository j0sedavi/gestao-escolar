<section class="cabecalho-pagina">
    <div>
        <h2>Turmas</h2>
        <p>Cadastro e organização das turmas.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/classes/create')) ?>" class="botao botao-primario">Nova turma</a>
    </div>
</section>

<section class="bloco-conteudo">
    <?php if ($classes === []): ?>
        <div class="vazio">Nenhuma turma cadastrada.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Ano letivo</th>
                    <th>Turno</th>
                    <th>Sala</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $classroom): ?>
                    <tr>
                        <td><?= e($classroom['nome']) ?></td>
                        <td><?= e((string) $classroom['ano_letivo']) ?></td>
                        <td><?= e(ucfirst($classroom['turno'])) ?></td>
                        <td><?= e($classroom['sala']) ?></td>
                        <td><span class="status"><?= e(ucfirst($classroom['status'])) ?></span></td>
                        <td>
                            <div class="linha-acoes">
                                <a href="<?= e(base_url('/classes/' . $classroom['id'] . '/edit')) ?>" class="botao">Editar</a>
                                <form method="post" action="<?= e(base_url('/classes/' . $classroom['id'] . '/delete')) ?>" data-confirm="Deseja excluir esta turma?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="botao botao-perigo">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
