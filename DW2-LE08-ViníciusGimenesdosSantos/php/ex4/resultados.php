<?php
// Definindo o vetor com os valores 1, 2, 3
$vetor = [1, 2, 3];

// Invertendo o vetor
$invertido = array_reverse($vetor);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Inversão</title>
</head>
<body>
    <h1>Vetor Invertido</h1>
    <p>O vetor original: [1, 2, 3]</p>
    <p>Vetor invertido:</p>
    <pre><?php print_r($invertido); ?></pre>
</body>
</html>
