<?php
include "conexao.php";

$sql = "UPDATE despesas SET
            nome = ?,
            valor = ?,
            tipo = ?,
            parcelas = ?,
            data = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $_POST['nome'],
    $_POST['valor'],
    $_POST['tipo'],
    $_POST['parcelas'],
    $_POST['data'],
    $_POST['id']
]);

header("Location: despesas.php");
