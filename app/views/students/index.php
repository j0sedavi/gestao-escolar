<section class="cabecalho-pagina">
    <div>
        <h2>Alunos</h2>
        <p>Consulta, cadastro e manutenção de alunos.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/students/create')) ?>" class="botao botao-primario">Novo cadastro</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/students')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario campo-largo">
                <label for="search">Buscar por nome ou CPF</label>
                <input type="text" id="search" name="search" value="<?= e((string) $search) ?>">
            </div>
        </div>
        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Buscar</button>
            <a href="<?= e(base_url('/students')) ?>" class="botao botao-secundario">Limpar</a>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($students === []): ?>
        <div class="vazio">Nenhum aluno encontrado.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Data de nascimento</th>
                    <th>Responsável</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= e($student['nome']) ?></td>
                        <td><?= e($student['cpf']) ?></td>
                        <td><?= e(format_date_br($student['data_nascimento'])) ?></td>
                        <td><?= e($student['nome_responsavel']) ?></td>
                        <td><span class="status"><?= e(ucfirst($student['status'])) ?></span></td>
                        <td>
                            <div class="linha-acoes">
                                <a href="<?= e(base_url('/students/' . $student['id'] . '/edit')) ?>" class="botao">Editar</a>
                                <form method="post" action="<?= e(base_url('/students/' . $student['id'] . '/delete')) ?>" data-confirm="Deseja excluir este aluno?">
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
