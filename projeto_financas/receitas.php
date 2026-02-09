<?php
include "conexao.php";
$receitas = $pdo->query("SELECT * FROM receitas ORDER BY data DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Receitas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #141e30, #243b55);
    color: #fff;
}
.glass {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border-radius: 20px;
}
</style>
</head>
<body>

<div class="container py-5">

<a href="index.php" class="btn btn-secondary mb-4">⬅ Dashboard</a>

<div class="glass p-4 mb-5">
<h3>➕ Nova Receita</h3>

<form action="inserir_receita.php" method="POST" class="row g-3">
    <div class="col-md-6">
        <input class="form-control" name="nome" placeholder="Nome da receita" required>
    </div>
    <div class="col-md-3">
        <input class="form-control" type="number" step="0.01" name="valor" placeholder="Valor" required>
    </div>
    <div class="col-md-3">
        <input class="form-control" type="date" name="data" required>
    </div>
    <div class="col-12">
        <button class="btn btn-success w-100">Salvar Receita</button>
    </div>
</form>
</div>

<div class="glass p-4">
<table class="table table-dark table-hover">
<tr>
<th>Data</th><th>Nome</th><th>Valor</th><th>Ações</th>
</tr>

<?php foreach ($receitas as $r): ?>
<tr>
<td><?= date('d/m/Y', strtotime($r['data'])) ?></td>
<td><?= $r['nome'] ?></td>
<td class="text-success">R$ <?= number_format($r['valor'],2,",",".") ?></td>
<td>
<a href="editar_receita.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
<a href="excluir_receita.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">🗑</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

</div>
</body>
</html>
