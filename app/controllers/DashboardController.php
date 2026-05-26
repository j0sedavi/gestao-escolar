<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DashboardModel;

final class DashboardController extends BaseController
{
    public function index(): void
    {
        $dashboardModel = new DashboardModel();

        $this->render('dashboard.index', [
            'pageTitle' => 'Painel Inicial',
            'stats' => $dashboardModel->getStats(),
        ]);
    }
}
