<?php $pageTitle = $pageTitle ?? 'Acesso'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - <?= e(app_name()) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="pagina-login">
    <main class="caixa-login-wrapper">
        <?php if ($success = flash('success')): ?>
            <div class="alerta alerta-sucesso"><?= e((string) $success) ?></div>
        <?php endif; ?>

        <?php if ($error = flash('error')): ?>
            <div class="alerta alerta-erro"><?= e((string) $error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</body>
</html>
