<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Services\AuthService;

$auth = new AuthService();

if ($auth->userId() === null) {
	redirect('login.php');
}

redirect('dashboard.php');
