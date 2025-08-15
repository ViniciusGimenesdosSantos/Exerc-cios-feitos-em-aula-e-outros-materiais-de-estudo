<?php
// Definindo o vetor com os valores "maçã", "banana", "maçã"
$frutas = ["maçã", "banana", "maçã"];

// Contando as ocorrências de cada fruta
$contagem = array_count_values($frutas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Contagem</title>
</head>
<body>
    <h1>Contagem das Ocorrências de Elementos</h1>
    <p>O vetor de frutas contém: ["maçã", "banana", "maçã"]</p>
    <p>Contagem das ocorrências:</p>
    <pre><?php print_r($contagem); ?></pre>
</body>
</html>
