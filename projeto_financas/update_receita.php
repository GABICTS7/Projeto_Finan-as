<?php
include "conexao.php";

$stmt = $pdo->prepare(
    "UPDATE receitas SET nome=?, valor=?, data=? WHERE id=?"
);

$stmt->execute([
    $_POST['nome'],
    $_POST['valor'],
    $_POST['data'],
    $_POST['id']
]);

header("Location: receitas.php");
