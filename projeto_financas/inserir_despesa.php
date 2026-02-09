<?php
include "conexao.php";

$nome   = $_POST['nome'];
$valor  = $_POST['valor'];
$tipo   = $_POST['tipo'];
$parcelas = $_POST['parcelas'];
$data   = $_POST['data'];

$valorParcela = $valor / $parcelas;
for ($i = 1; $i <= $parcelas; $i++) {

$dataParcela = date(
    'Y-m-d',
    strtotime("+".($i-1)." month", strtotime($data))
);

    $stmt = $pdo->prepare(
        "INSERT INTO despesas
        (nome, valor, tipo, parcelas, parcela_atual, data)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $nome,
        $valorParcela,
        $tipo,
        $parcelas,
        $i,
        $dataParcela
    ]);
}
header("Location: despesas.php");
