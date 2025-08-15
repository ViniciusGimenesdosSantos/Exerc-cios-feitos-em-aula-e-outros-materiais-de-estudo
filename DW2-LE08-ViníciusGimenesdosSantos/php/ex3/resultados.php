<?php
// Definindo o vetor com os valores 1 e 2
$vetor = [1, 2];

// Definindo o multiplicador
$multiplicador = 3;

// Multiplicando os elementos do vetor pelo multiplicador
$resultado = array_map(function($numero) use ($multiplicador) {
    return $numero * $multiplicador;
}, $vetor);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Multiplicação</title>
</head>
<body>
    <h1>Resultado da Multiplicação dos Elementos</h1>
    <p>O vetor original: [1, 2]</p>
    <p>Multiplicador: 3</p>
    <p>Resultado da multiplicação:</p>
    <pre><?php print_r($resultado); ?></pre>
</body>
</html>
