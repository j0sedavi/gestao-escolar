<section class="cabecalho-pagina">
    <div>
        <h2>Relatórios</h2>
        <p>Acesso rápido aos relatórios simples do sistema.</p>
    </div>
</section>

<section class="bloco-conteudo">
    <table class="tabela-padrao">
        <thead>
            <tr>
                <th>Relatório</th>
                <th>Descrição</th>
                <th>Acesso</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lista de alunos por turma</td>
                <td>Exibe alunos com matrícula ativa em uma turma selecionada.</td>
                <td><a href="<?= e(base_url('/reports/class-students')) ?>" class="botao">Abrir</a></td>
            </tr>
            <tr>
                <td>Boletim do aluno</td>
                <td>Consulta das notas, médias e situação final do aluno.</td>
                <td><a href="<?= e(base_url('/reports/student-report-card')) ?>" class="botao">Abrir</a></td>
            </tr>
            <tr>
                <td>Frequência do aluno</td>
                <td>Histórico de presença e faltas por aluno.</td>
                <td><a href="<?= e(base_url('/reports/student-attendance')) ?>" class="botao">Abrir</a></td>
            </tr>
            <tr>
                <td>Professores cadastrados</td>
                <td>Lista geral de professores ativos e inativos.</td>
                <td><a href="<?= e(base_url('/reports/teachers')) ?>" class="botao">Abrir</a></td>
            </tr>
            <tr>
                <td>Matrículas ativas</td>
                <td>Relação das matrículas registradas no sistema.</td>
                <td><a href="<?= e(base_url('/reports/active-enrollments')) ?>" class="botao">Abrir</a></td>
            </tr>
        </tbody>
    </table>
</section>
