<?php
include "conexao.php";
$despesas = $pdo->query("SELECT * FROM despesas ORDER BY data DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Despesas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:#fff }
.glass { background:rgba(255,255,255,.08); backdrop-filter:blur(12px); border-radius:20px }
</style>
</head>
<body>

<div class="container py-5">

<a href="index.php" class="btn btn-secondary mb-4">⬅ Dashboard</a>

<div class="glass p-4 mb-5">
<h3>➖ Nova Despesa</h3>

<form action="inserir_despesa.php" method="POST" class="row g-3">
<input class="form-control col-md-4" name="nome" placeholder="Despesa" required>
<input class="form-control col-md-2" type="number" step="0.01" name="valor" placeholder="Valor" required>

<select class="form-control col-md-2" name="tipo">
<option value="fixa">Fixa</option>
<option value="variavel">Variável</option>
</select>

<input class="form-control col-md-2" type="number" name="parcelas" value="1" min="1">
<input class="form-control col-md-2" type="date" name="data" required>

<button class="btn btn-danger w-100">Salvar Despesa</button>
</form>
</div>

<div class="glass p-4">
<table class="table table-dark table-hover">
<tr>
<th>Data</th><th>Nome</th><th>Tipo</th><th>Parcela</th><th>Valor</th><th>Ações</th>
</tr>

<?php foreach ($despesas as $d): ?>
<tr>
<td><?= date('d/m/Y', strtotime($d['data'])) ?></td>
<td><?= $d['nome'] ?></td>
<td><?= ucfirst($d['tipo']) ?></td>
<td><?= $d['parcelas']>1?"1/{$d['parcelas']}":"-" ?></td>
<td class="text-danger">R$ <?= number_format($d['valor'],2,",",".") ?></td>
<td>
<a href="editar_despesa.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
<a href="excluir_despesa.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger">🗑</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</div>
</body>
</html>
