<section class="cabecalho-pagina">
    <div>
        <h2>Matrículas ativas</h2>
        <p>Consulta geral das matrículas registradas no sistema.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <?php if ($items === []): ?>
        <div class="vazio">Nenhuma matrícula encontrada.</div>
    <?php else: ?>
        <table class="tabela-padrao">
            <thead>
                <tr>
                    <th>Aluno</th>
                    <th>Turma</th>
                    <th>Data da matrícula</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['aluno_nome']) ?></td>
                        <td><?= e($item['turma_nome']) ?> - <?= e((string) $item['ano_letivo']) ?></td>
                        <td><?= e(format_date_br($item['data_matricula'])) ?></td>
                        <td><span class="status"><?= e(ucfirst($item['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
