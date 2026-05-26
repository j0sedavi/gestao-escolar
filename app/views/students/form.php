<?php
$studentData = $student ?? [];
$isEditing = $student !== null;
?>
<section class="cabecalho-pagina">
    <div>
        <h2><?= $isEditing ? 'Editar aluno' : 'Cadastrar aluno' ?></h2>
        <p>Preencha os dados cadastrais do aluno.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/students')) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="post" action="<?= e(base_url($formAction)) ?>" class="formulario-padrao">
        <?= csrf_field() ?>
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= e((string) $studentData['id']) ?>">
        <?php endif; ?>

        <div class="grid-formulario">
            <div class="campo-formulario campo-largo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= e((string) old('nome', $studentData['nome'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="data_nascimento">Data de nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?= e((string) old('data_nascimento', to_date_input($studentData['data_nascimento'] ?? ''))) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" value="<?= e((string) old('cpf', $studentData['cpf'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?= e((string) old('telefone', $studentData['telefone'] ?? '')) ?>">
            </div>

            <div class="campo-formulario">
                <label for="telefone_responsavel">Telefone do responsável</label>
                <input type="text" id="telefone_responsavel" name="telefone_responsavel" value="<?= e((string) old('telefone_responsavel', $studentData['telefone_responsavel'] ?? '')) ?>">
            </div>

            <div class="campo-formulario campo-largo">
                <label for="endereco">Endereço</label>
                <textarea id="endereco" name="endereco"><?= e((string) old('endereco', $studentData['endereco'] ?? '')) ?></textarea>
            </div>

            <div class="campo-formulario campo-largo">
                <label for="nome_responsavel">Nome do responsável</label>
                <input type="text" id="nome_responsavel" name="nome_responsavel" value="<?= e((string) old('nome_responsavel', $studentData['nome_responsavel'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="ativo" <?= selected(old('status', $studentData['status'] ?? 'ativo'), 'ativo') ?>>Ativo</option>
                    <option value="inativo" <?= selected(old('status', $studentData['status'] ?? 'ativo'), 'inativo') ?>>Inativo</option>
                </select>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Salvar</button>
            <a href="<?= e(base_url('/students')) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>
