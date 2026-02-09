<?php
include "conexao.php";

$pdo->prepare("DELETE FROM receitas WHERE id=?")
    ->execute([$_GET['id']]);

header("Location: receitas.php");
