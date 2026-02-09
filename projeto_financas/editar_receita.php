<?php
include "conexao.php";

$id = $_GET['id'];
$r = $pdo->query("SELECT * FROM receitas WHERE id=$id")->fetch();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Receita</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg,#141e30,#243b55); color:#fff }
.glass { background:rgba(255,255,255,.08); backdrop-filter:blur(10px); border-radius:20px }
</style>
</head>
<body>

<div class="container py-5">
<a href="receitas.php" class="btn btn-secondary mb-4">⬅ Voltar</a>

<div class="glass p-4">
<h3>✏️ Editar Receita</h3>

<form action="update_receita.php" method="POST" class="row g-3">
<input type="hidden" name="id" value="<?= $r['id'] ?>">

<div class="col-md-6">
<input class="form-control" name="nome" value="<?= $r['nome'] ?>" required>
</div>

<div class="col-md-3">
<input class="form-control" type="number" step="0.01" name="valor" value="<?= $r['valor'] ?>" required>
</div>

<div class="col-md-3">
<input class="form-control" type="date" name="data" value="<?= $r['data'] ?>" required>
</div>

<button class="btn btn-warning w-100">Atualizar</button>
</form>
</div>
</div>
</body>
</html>
