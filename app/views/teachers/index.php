<section class="cabecalho-pagina">
    <div>
        <h2>Professores</h2>
        <p>Cadastro e acompanhamento dos professores.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/teachers/create')) ?>" class="botao botao-primario">Novo cadastro</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="get" action="<?= e(base_url('/teachers')) ?>" class="formulario-padrao">
        <div class="grid-formulario">
            <div class="campo-formulario campo-largo">
                <label for="search">Buscar por nome, CPF ou disciplina</label>
                <input type="text" id="search" name="search" value="<?= e((string) $search) ?>">
            </div>
        </div>
        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Buscar</button>
            <a href="<?= e(base_url('/teachers')) ?>" class="botao botao-secundario">Limpar</a>
        </div>
    </form>
</section>

<section class="bloco-conteudo">
    <?php if ($teachers === []): ?>
        <div class="vazio">Nenhum professor encontrado.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Disciplina</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $teacher): ?>
                    <tr>
                        <td><?= e($teacher['nome']) ?></td>
                        <td><?= e($teacher['cpf']) ?></td>
                        <td><?= e($teacher['disciplina']) ?></td>
                        <td><?= e($teacher['email']) ?></td>
                        <td><span class="status"><?= e(ucfirst($teacher['status'])) ?></span></td>
                        <td>
                            <div class="linha-acoes">
                                <a href="<?= e(base_url('/teachers/' . $teacher['id'] . '/edit')) ?>" class="botao">Editar</a>
                                <form method="post" action="<?= e(base_url('/teachers/' . $teacher['id'] . '/delete')) ?>" data-confirm="Deseja excluir este professor?">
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
