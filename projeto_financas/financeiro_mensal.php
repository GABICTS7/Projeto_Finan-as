<?php
include "conexao.php";

$dados = $pdo->query("
    SELECT data, nome, valor, 'Receita' tipo, NULL parcelas
    FROM receitas

    UNION ALL

    SELECT data, nome, valor * -1, 'Despesa', parcelas
    FROM despesas

    ORDER BY data
")->fetchAll(PDO::FETCH_ASSOC);

$meses = [];
foreach ($dados as $d) {
    $mes = date('Y-m', strtotime($d['data']));
    $meses[$mes][] = $d;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Visão Geral</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color: #fff;
}
.glass {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,.4);
}
.mes-titulo {
    font-size: 20px;
    font-weight: 600;
}
</style>
</head>
<body>

<div class="container py-5">

<a href="index.php" class="btn btn-secondary mb-4">⬅ Voltar ao Dashboard</a>

<h2 class="mb-4">📅 Visão Geral — Financeiro Mensal</h2>

<?php foreach ($meses as $mes => $linhas): ?>
<?php
$totalReceitas = 0;
$totalDespesas = 0;

foreach ($linhas as $l) {
    if ($l['valor'] > 0) $totalReceitas += $l['valor'];
    else $totalDespesas += $l['valor'];
}
$saldo = $totalReceitas + $totalDespesas;
?>

<div class="glass p-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="mes-titulo">
            <?= date('m/Y', strtotime($mes . '-01')) ?>
        </div>
        <div ?>
        </div>
    </div>

    <table class="table table-dark table-hover align-middle">
        <tr>
            <th>Data</th>
            <th>Descrição</th>
            <th>Tipo</th>
            <th>Parcela</th>
            <th>Valor</th>
        </tr>

        <?php foreach ($linhas as $l): ?>
        <tr>
            <td><?= date('d/m', strtotime($l['data'])) ?></td>
            <td><?= $l['nome'] ?></td>
            <td>
                <span class="badge <?= $l['tipo']=='Receita'?'bg-success':'bg-danger' ?>">
                    <?= $l['tipo'] ?>
                </span>
            </td>
            <td>
                <?= ($l['parcelas'] > 1) ? "1/{$l['parcelas']}" : "-" ?>
            </td>
            <td class="<?= $l['valor'] > 0 ? 'text-success':'text-danger' ?>">
                R$ <?= number_format($l['valor'],2,",",".") ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="row text-center mt-3 fw-bold">
        <div class="col text-success">
            Receitas: R$ <?= number_format($totalReceitas,2,",",".") ?>
        </div>
        <div class="col text-danger">
            Despesas: R$ <?= number_format(abs($totalDespesas),2,",",".") ?>
        </div>
        <div class="col <?= $saldo>=0?'text-success':'text-danger' ?>">
            Saldo: R$ <?= number_format($saldo,2,",",".") ?>
        </div>
    </div>

</div>
<?php endforeach; ?>

</div>

</body>
</html>
