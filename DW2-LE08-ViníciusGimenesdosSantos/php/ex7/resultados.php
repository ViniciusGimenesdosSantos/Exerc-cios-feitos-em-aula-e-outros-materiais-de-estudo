<?php
// Definindo o vetor com os valores 10 e 20
$numeros = [10, 20];

// Definindo o valor limite
$limite = 15;

// Filtrando os números maiores que o limite
$filtrados = array_filter($numeros, function($numero) use ($limite) {
    return $numero > $limite;
});
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Filtragem</title>
</head>
<body>
    <h1>Resultado da Filtragem</h1>
    <p>O vetor de números contém: [10, 20]</p>
    <p>Limite: 15</p>
    <p>Números filtrados (maiores que o limite):</p>
    <pre><?php print_r($filtrados); ?></pre>
</body>
</html>
