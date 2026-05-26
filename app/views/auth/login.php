<section class="caixa-login">
    <div class="cabecalho-login">
        <h2>Acesso administrativo</h2>
        <p>Informe seu usuário e senha para entrar no sistema.</p>
    </div>

    <form method="post" action="<?= e(base_url('/login')) ?>" class="formulario-padrao">
        <?= csrf_field() ?>

        <div class="campo-formulario">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" value="<?= e((string) old('usuario')) ?>" required>
        </div>

        <div class="campo-formulario">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>

        <div class="acoes-formulario">
            <button type="submit" class="botao botao-primario">Entrar</button>
        </div>
    </form>

    <div class="credenciais-padrao">
        <strong>Usuário padrão:</strong> admin<br>
        <strong>Senha padrão:</strong> admin123
    </div>
</section>
