<section class="cabecalho-pagina">
    <div>
        <h2>Professores cadastrados</h2>
        <p>Relação completa de professores cadastrados no sistema.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <?php if ($teachers === []): ?>
        <div class="vazio">Nenhum professor cadastrado.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Disciplina</th>
                    <th>E-mail</th>
                    <th>Status</th>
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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
