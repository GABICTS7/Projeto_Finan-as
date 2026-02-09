<?php
include "conexao.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM despesas WHERE id = ?");
$stmt->execute([$id]);

header("Location: despesas.php");
?>