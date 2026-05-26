<?php
$teacherData = $teacher ?? [];
$isEditing = $teacher !== null;
?>
<section class="cabecalho-pagina">
    <div>
        <h2><?= $isEditing ? 'Editar professor' : 'Cadastrar professor' ?></h2>
        <p>Preencha os dados do professor.</p>
    </div>
    <div class="acoes-listagem">
        <a href="<?= e(base_url('/teachers')) ?>" class="botao botao-secundario">Cancelar</a>
    </div>
</section>

<section class="bloco-conteudo">
    <form method="post" action="<?= e(base_url($formAction)) ?>" class="formulario-padrao">
        <?= csrf_field() ?>
        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= e((string) $teacherData['id']) ?>">
        <?php endif; ?>

        <div class="grid-formulario">
            <div class="campo-formulario campo-largo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= e((string) old('nome', $teacherData['nome'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" value="<?= e((string) old('cpf', $teacherData['cpf'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?= e((string) old('telefone', $teacherData['telefone'] ?? '')) ?>">
            </div>

            <div class="campo-formulario">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= e((string) old('email', $teacherData['email'] ?? '')) ?>">
            </div>

            <div class="campo-formulario">
                <label for="disciplina">Disciplina</label>
                <input type="text" id="disciplina" name="disciplina" value="<?= e((string) old('disciplina', $teacherData['disciplina'] ?? '')) ?>" required>
            </div>

            <div class="campo-formulario">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="ativo" <?= selected(old('status', $teacherData['status'] ?? 'ativo'), 'ativo') ?>>Ativo</option>
                    <option value="inativo" <?= selected(old('status', $teacherData['status'] ?? 'ativo'), 'inativo') ?>>Inativo</option>
                </select>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Salvar</button>
            <a href="<?= e(base_url('/teachers')) ?>" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>
