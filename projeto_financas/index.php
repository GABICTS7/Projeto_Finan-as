<?php
include "conexao.php";

$totalReceitas = $pdo->query("SELECT SUM(valor) FROM receitas")->fetchColumn() ?? 0;
$totalDespesas = $pdo->query("SELECT SUM(valor) FROM despesas")->fetchColumn() ?? 0;
$saldo = $totalReceitas - $totalDespesas;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Financeiro</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #fff;
}

.glass {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

.card-value {
    font-size: 28px;
    font-weight: bold;
}

.btn-glow {
    border-radius: 30px;
    padding: 14px 26px;
    font-weight: 600;
}

.btn-glow:hover {
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
}
</style>
</head>

<body>

<div class="container py-5">

    <h1 class="text-center mb-5">💸 Meu Financeiro</h1>

    <!-- CARDS -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass p-4 text-center">
                <div class="text-success">Receitas</div>
                <div class="card-value text-success">
                    R$ <?= number_format($totalReceitas,2,",",".") ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass p-4 text-center">
                <div class="text-danger">Despesas</div>
                <div class="card-value text-danger">
                    R$ <?= number_format($totalDespesas,2,",",".") ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass p-4 text-center">
                <div class="text-info">Saldo</div>
                <div class="card-value text-info">
                    R$ <?= number_format($saldo,2,",",".") ?>
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICOS -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="glass p-4">
                <h5 class="text-center mb-3">Distribuição Geral</h5>
                <canvas id="graficoDonut"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="glass p-4">
                <h5 class="text-center mb-3">Impacto Financeiro</h5>
                <canvas id="graficoBarra"></canvas>
            </div>
        </div>
    </div>

    <!-- BOTÕES -->
    <div class="d-flex justify-content-center gap-4">
        <a href="receitas.php" class="btn btn-success btn-glow">➕ Receita</a>
        <a href="despesas.php" class="btn btn-danger btn-glow">➖ Despesa</a>
        <a href="financeiro_mensal.php" class="btn btn-info btn-glow">📅 Visão Geral</a>
    </div>

</div>

<script>
// DOUGHNUT
new Chart(document.getElementById('graficoDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Receitas', 'Despesas'],
        datasets: [{
            data: [<?= $totalReceitas ?>, <?= $totalDespesas ?>],
            backgroundColor: ['#2ecc71', '#e74c3c'],
            borderWidth: 0
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: '#fff' }
            }
        }
    }
});

// BARRA
new Chart(document.getElementById('graficoBarra'), {
    type: 'bar',
    data: {
        labels: ['Receitas', 'Despesas', 'Saldo'],
        datasets: [{
            data: [<?= $totalReceitas ?>, <?= $totalDespesas ?>, <?= $saldo ?>],
            backgroundColor: ['#2ecc71', '#e74c3c', '#00c6ff']
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: { ticks: { color: '#fff' } },
            y: { ticks: { color: '#fff' } }
        }
    }
});
</script>

</body>
</html>
