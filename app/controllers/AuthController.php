<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Models\UserModel;

final class AuthController extends BaseController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/');
        }

        $this->render('auth.login', ['pageTitle' => 'Acesso ao Sistema'], 'guest');
    }

    public function login(): void
    {
        $username = $this->sanitize((string) ($_POST['usuario'] ?? ''));
        $password = (string) ($_POST['senha'] ?? '');

        if ($username === '' || $password === '') {
            $this->redirectBackWithInput('/login', ['usuario' => $username], 'Informe usuario e senha.');
        }

        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        if ($user === null || !password_verify($password, $user['senha_hash'])) {
            $this->redirectBackWithInput('/login', ['usuario' => $username], 'Credenciais invalidas.');
        }

        Auth::login($user);
        $this->redirectWithMessage('/', 'Acesso realizado com sucesso.');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
