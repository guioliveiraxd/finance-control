<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Middleware\AuthMiddleware;
use App\Repositories\TransactionRepository;
use App\Services\AuthService;
use App\Services\ReportService;

AuthMiddleware::requireAuth();

$auth = new AuthService();
$userId = (int) $auth->userId();
$user = $auth->currentUser();

$reportService = new ReportService();
$data = $reportService->dashboardData($userId);

$transactions = new TransactionRepository();
$proximasPagar = $transactions->latestByType($userId, 'saida', 4);
$proximasReceber = $transactions->latestByType($userId, 'entrada', 4);
$despesasMes = $data['expenses_category'];

$meses = [
    1 => 'Jan',
    2 => 'Fev',
    3 => 'Mar',
    4 => 'Abr',
    5 => 'Mai',
    6 => 'Jun',
    7 => 'Jul',
    8 => 'Ago',
    9 => 'Set',
    10 => 'Out',
    11 => 'Nov',
    12 => 'Dez',
];

$movMap = [];
foreach ($data['movement'] as $row) {
    $movMap[$row['ym']] = [
        'receitas' => (float) $row['receitas'],
        'despesas' => (float) $row['despesas'],
    ];
}

$chartData = [];
for ($i = 5; $i >= 0; $i--) {
    $ts = strtotime("-{$i} month");
    $ym = date('Y-m', $ts);
    $mesNome = $meses[(int) date('n', $ts)];

    $chartData[] = [
        'mes' => $mesNome,
        'receitas' => $movMap[$ym]['receitas'] ?? 0,
        'despesas' => $movMap[$ym]['despesas'] ?? 0,
    ];
}

$chartLabels = array_column($chartData, 'mes');
$chartReceitas = array_map(static fn($item): float => (float) $item['receitas'], $chartData);
$chartDespesas = array_map(static fn($item): float => (float) $item['despesas'], $chartData);

$despesasChartLabels = [];
$despesasChartData = [];
foreach ($despesasMes as $despesa) {
    $despesasChartLabels[] = (string) ($despesa['category'] ?: 'Sem categoria');
    $despesasChartData[] = (float) $despesa['total'];
}

if (count($despesasChartLabels) === 0) {
    $despesasChartLabels = ['Sem despesas'];
    $despesasChartData = [1];
}

$totalReceberMes = (float) ($data['totals']['entradas'] ?? 0);
$totalPagarMes = (float) ($data['totals']['saidas'] ?? 0);
$saldoTotal = (float) $data['balance'];
$poupanca = $saldoTotal * 0.35;
$carteira = $saldoTotal - $poupanca;

$cssVersion = (string) filemtime(__DIR__ . '/css/style.css');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard Financeiro</title>
	<link rel="stylesheet" href="css/style.css?v=<?= $cssVersion ?>">
</head>
<body>
<div class="dash-layout">
	<aside class="dash-sidebar">
		<div class="dash-brand">Orçamento Pessoal</div>
		<nav class="dash-menu">
			<a href="dashboard.php" class="active">Visão Geral</a>
			<a href="list.php">Extrato</a>
			<a href="form.php">Nova Transação</a>
			<a href="login.php?logout=1">Sair</a>
		</nav>
	</aside>

	<main class="dash-main">
		<header class="dash-topbar">
			<h1>Visão Geral | <?= e((string) ($user['name'] ?? 'Usuário')) ?></h1>
			<span>Hoje: <?= date('d/m/Y') ?></span>
		</header>

		<section class="dash-cards-row">
			<article class="dash-card dash-card-in">
				<div class="dash-card-title">Contas a Receber</div>
				<div class="dash-card-value">R$ <?= number_format($totalReceberMes, 2, ',', '.') ?></div>
				<div class="dash-progress"><span style="width: 78%"></span></div>
			</article>

			<article class="dash-card dash-card-out">
				<div class="dash-card-title">Contas a Pagar</div>
				<div class="dash-card-value">R$ <?= number_format($totalPagarMes, 2, ',', '.') ?></div>
				<div class="dash-progress"><span style="width: 64%"></span></div>
			</article>

			<article class="dash-card">
				<div class="dash-card-title">Saldo em Contas</div>
				<div class="dash-mini-lines">
					<div><span>Poupança</span><strong>R$ <?= number_format($poupanca, 2, ',', '.') ?></strong></div>
					<div><span>Carteira</span><strong>R$ <?= number_format($carteira, 2, ',', '.') ?></strong></div>
					<div><span>Total</span><strong>R$ <?= number_format($saldoTotal, 2, ',', '.') ?></strong></div>
				</div>
			</article>
		</section>

		<section class="dash-grid">
			<article class="dash-panel">
				<h2>Próximas Contas a Pagar</h2>
				<ul class="dash-list">
					<?php if (count($proximasPagar) === 0): ?>
						<li>Nenhuma conta a pagar.</li>
					<?php else: ?>
						<?php foreach ($proximasPagar as $item): ?>
							<li>
								<span><?= e($item['description']) ?> (<?= e($item['category_name'] ?? 'Sem categoria') ?>)</span>
								<strong>R$ <?= number_format((float) $item['amount'], 2, ',', '.') ?></strong>
							</li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>
			</article>

			<article class="dash-panel">
				<h2>Próximas Contas a Receber</h2>
				<ul class="dash-list">
					<?php if (count($proximasReceber) === 0): ?>
						<li>Nenhuma conta a receber.</li>
					<?php else: ?>
						<?php foreach ($proximasReceber as $item): ?>
							<li>
								<span><?= e($item['description']) ?> (<?= e($item['category_name'] ?? 'Sem categoria') ?>)</span>
								<strong>R$ <?= number_format((float) $item['amount'], 2, ',', '.') ?></strong>
							</li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>
			</article>

			<article class="dash-panel dash-chart-panel">
				<h2>Movimentações por Mês</h2>
				<div class="chart-wrap"><canvas id="movimentacoesChart"></canvas></div>
			</article>

			<article class="dash-panel">
				<h2>Maiores Despesas do Mês</h2>
				<div class="chart-wrap chart-wrap-small"><canvas id="despesasChart"></canvas></div>
				<ul class="dash-expenses">
					<?php if (count($despesasMes) === 0): ?>
						<li>
							<span>Sem despesas no mês</span>
						</li>
					<?php else: ?>
						<?php foreach ($despesasMes as $despesa): ?>
							<li>
								<div class="line-head">
									<span><?= e((string) ($despesa['category'] ?? 'Sem categoria')) ?></span>
									<strong>R$ <?= number_format((float) $despesa['total'], 2, ',', '.') ?></strong>
								</div>
								<div class="line-progress">
									<span style="width: <?= (int) max(12, min(100, ($despesa['total'] / max(1, $totalPagarMes)) * 100)) ?>%"></span>
								</div>
							</li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>
			</article>
		</section>
	</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const chartLabels = <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>;
const chartReceitas = <?= json_encode($chartReceitas, JSON_NUMERIC_CHECK) ?>;
const chartDespesas = <?= json_encode($chartDespesas, JSON_NUMERIC_CHECK) ?>;
const expensesLabels = <?= json_encode($despesasChartLabels, JSON_UNESCAPED_UNICODE) ?>;
const expensesData = <?= json_encode($despesasChartData, JSON_NUMERIC_CHECK) ?>;

const formatBRL = (value) => new Intl.NumberFormat('pt-BR', {
	style: 'currency',
	currency: 'BRL'
}).format(value || 0);

new Chart(document.getElementById('movimentacoesChart'), {
	type: 'bar',
	data: {
		labels: chartLabels,
		datasets: [
			{
				label: 'Despesas',
				data: chartDespesas,
				backgroundColor: '#f472b6',
				borderRadius: 6,
				maxBarThickness: 22
			},
			{
				label: 'Receitas',
				data: chartReceitas,
				backgroundColor: '#38bdf8',
				borderRadius: 6,
				maxBarThickness: 22
			}
		]
	},
	options: {
		responsive: true,
		maintainAspectRatio: false,
		plugins: {
			legend: {
				position: 'top'
			},
			tooltip: {
				callbacks: {
					label: function(context) {
						return context.dataset.label + ': ' + formatBRL(context.parsed.y);
					}
				}
			}
		},
		scales: {
			y: {
				beginAtZero: true,
				ticks: {
					callback: function(value) {
						return formatBRL(value);
					}
				}
			}
		}
	}
});

new Chart(document.getElementById('despesasChart'), {
	type: 'doughnut',
	data: {
		labels: expensesLabels,
		datasets: [{
			data: expensesData,
			backgroundColor: ['#ef4444', '#f97316', '#eab308', '#0ea5e9', '#8b5cf6'],
			borderWidth: 0
		}]
	},
	options: {
		responsive: true,
		maintainAspectRatio: false,
		plugins: {
			legend: {
				position: 'bottom'
			},
			tooltip: {
				callbacks: {
					label: function(context) {
						return context.label + ': ' + formatBRL(context.parsed);
					}
				}
			}
		}
	}
});
</script>
</body>
</html>
