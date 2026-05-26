<section class="cabecalho-pagina">
    <div>
        <h2>Painel Inicial</h2>
        <p>Resumo geral das informações cadastradas no sistema.</p>
    </div>
</section>

<section class="grade-indicadores">
    <article class="caixa-indicador">
        <h3>Total de alunos</h3>
        <p><?= e((string) ($stats['students'] ?? 0)) ?></p>
    </article>
    <article class="caixa-indicador">
        <h3>Total de professores</h3>
        <p><?= e((string) ($stats['teachers'] ?? 0)) ?></p>
    </article>
    <article class="caixa-indicador">
        <h3>Total de turmas</h3>
        <p><?= e((string) ($stats['classes'] ?? 0)) ?></p>
    </article>
    <article class="caixa-indicador">
        <h3>Matrículas ativas</h3>
        <p><?= e((string) ($stats['active_enrollments'] ?? 0)) ?></p>
    </article>
</section>

<section class="painel-informativo">
    <h3>Orientações iniciais</h3>
    <ul class="lista-institucional">
        <li>Utilize o menu superior para acessar os cadastros e relatórios.</li>
        <li>Mantenha os dados de alunos, professores e turmas sempre atualizados.</li>
        <li>As páginas internas são protegidas por sessão e exigem autenticação.</li>
    </ul>
</section>
