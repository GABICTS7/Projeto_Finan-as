<?php
include "conexao.php";
$id = $_GET['id'];
$d = $pdo->query("SELECT * FROM despesas WHERE id=$id")->fetch();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Despesa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:#fff }
.glass { background:rgba(255,255,255,.08); backdrop-filter:blur(12px); border-radius:20px }
</style>
</head>
<body>

<div class="container py-5">

<a href="despesas.php" class="btn btn-secondary mb-4">⬅ Voltar</a>

<div class="glass p-4">
<h3>✏️ Editar Despesa</h3>

<form action="update_despesa.php" method="POST" class="row g-3">
<input type="hidden" name="id" value="<?= $d['id'] ?>">

<input class="form-control col-md-4" name="nome" value="<?= $d['nome'] ?>" required>
<input class="form-control col-md-2" type="number" step="0.01" name="valor" value="<?= $d['valor'] ?>" required>

<select class="form-control col-md-2" name="tipo">
<option <?= $d['tipo']=="fixa"?"selected":"" ?>>fixa</option>
<option <?= $d['tipo']=="variavel"?"selected":"" ?>>variavel</option>
</select>

<input class="form-control col-md-2" type="number" name="parcelas" value="<?= $d['parcelas'] ?>" min="1">
<input class="form-control col-md-2" type="date" name="data" value="<?= $d['data'] ?>" required>

<button class="btn btn-warning w-100">Atualizar Despesa</button>
</form>
</div>

</div>
</body>
</html>
