<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Controllers\AuthController;
use App\Core\Csrf;
use App\Services\AuthService;

$auth = new AuthService();
$authController = new AuthController();

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
	$auth->logout();
	redirect('login.php?success=Sess%C3%A3o+encerrada+com+sucesso');
}

if ($auth->userId() !== null) {
	redirect('dashboard.php');
}

$mode = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$error = trim((string) ($_GET['error'] ?? ''));
$success = trim((string) ($_GET['success'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$submittedMode = ($_POST['mode'] ?? 'login') === 'register' ? 'register' : 'login';

	if ($submittedMode === 'register') {
		$response = $authController->register($_POST);

		if (!$response['ok']) {
			redirect('login.php?mode=register&error=' . urlencode((string) $response['message']));
		}

		redirect('dashboard.php');
	}

	$response = $authController->login($_POST);

	if (!$response['ok']) {
		redirect('login.php?error=' . urlencode((string) $response['message']));
	}

	redirect('dashboard.php');
}

$cssVersion = (string) filemtime(__DIR__ . '/css/style.css');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $mode === 'register' ? 'Cadastro' : 'Login' ?> | Finance</title>
	<link rel="stylesheet" href="css/style.css?v=<?= $cssVersion ?>">
</head>
<body>
<main class="container auth-container">
	<h1><?= $mode === 'register' ? 'Criar conta' : 'Acessar conta' ?></h1>

	<?php if ($success !== ''): ?>
		<div class="alert alert-success"><?= e($success) ?></div>
	<?php endif; ?>

	<?php if ($error !== ''): ?>
		<div class="alert alert-error"><?= e($error) ?></div>
	<?php endif; ?>

	<form method="POST" class="card form-card">
		<input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
		<input type="hidden" name="mode" value="<?= e($mode) ?>">

		<?php if ($mode === 'register'): ?>
			<label for="name">Nome</label>
			<input id="name" name="name" required maxlength="80">
		<?php endif; ?>

		<label for="email">Email</label>
		<input id="email" type="email" name="email" required maxlength="120">

		<label for="password">Senha</label>
		<input id="password" type="password" name="password" required minlength="6" maxlength="120">

		<div class="form-actions">
			<button type="submit" class="btn btn-primary"><?= $mode === 'register' ? 'Cadastrar' : 'Entrar' ?></button>
			<?php if ($mode === 'register'): ?>
				<a href="login.php" class="btn btn-secondary">Já tenho conta</a>
			<?php else: ?>
				<a href="login.php?mode=register" class="btn btn-secondary">Criar conta</a>
			<?php endif; ?>
		</div>
	</form>
</main>
</body>
</html>
