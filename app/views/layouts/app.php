<?php

use App\Helpers\Auth;

$pageTitle = $pageTitle ?? app_name();
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - <?= e(app_name()) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
    <header class="topo-sistema">
        <div class="topo-conteudo">
            <div>
                <h1><?= e(app_name()) ?></h1>
                <p class="subtitulo-topo">Ambiente administrativo institucional</p>
            </div>
            <div class="dados-usuario">
                <span><?= e($user['nome'] ?? '') ?></span>
                <span class="nivel-acesso"><?= e($user['nivel_acesso'] ?? '') ?></span>
            </div>
        </div>
    </header>

    <nav class="menu-principal">
        <div class="menu-container">
            <a href="<?= e(base_url('/')) ?>" class="<?= is_active_route('/') ? 'ativo' : '' ?>">Início</a>
            <a href="<?= e(base_url('/students')) ?>" class="<?= is_active_route('/students') ? 'ativo' : '' ?>">Alunos</a>
            <a href="<?= e(base_url('/teachers')) ?>" class="<?= is_active_route('/teachers') ? 'ativo' : '' ?>">Professores</a>
            <a href="<?= e(base_url('/classes')) ?>" class="<?= is_active_route('/classes') ? 'ativo' : '' ?>">Turmas</a>
            <a href="<?= e(base_url('/enrollments')) ?>" class="<?= is_active_route('/enrollments') ? 'ativo' : '' ?>">Matrículas</a>
            <a href="<?= e(base_url('/grades')) ?>" class="<?= is_active_route('/grades') ? 'ativo' : '' ?>">Notas</a>
            <a href="<?= e(base_url('/attendance')) ?>" class="<?= is_active_route('/attendance') ? 'ativo' : '' ?>">Frequência</a>
            <a href="<?= e(base_url('/reports')) ?>" class="<?= is_active_route('/reports') ? 'ativo' : '' ?>">Relatórios</a>
            <form method="post" action="<?= e(base_url('/logout')) ?>" class="form-logout">
                <?= csrf_field() ?>
                <button type="submit" class="link-sair">Sair</button>
            </form>
        </div>
    </nav>

    <main class="conteudo-principal">
        <?php if ($success = flash('success')): ?>
            <div class="alerta alerta-sucesso"><?= e((string) $success) ?></div>
        <?php endif; ?>

        <?php if ($error = flash('error')): ?>
            <div class="alerta alerta-erro"><?= e((string) $error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
