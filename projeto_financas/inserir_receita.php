<?php
include "conexao.php";

$stmt = $pdo->prepare(
    "INSERT INTO receitas (nome, valor, data) VALUES (?, ?, ?)"
);

$stmt->execute([
    $_POST['nome'],
    $_POST['valor'],
    $_POST['data']
]);

header("Location: receitas.php");
