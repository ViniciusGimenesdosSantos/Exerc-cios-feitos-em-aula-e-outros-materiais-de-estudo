<?php
// Definindo o vetor com os valores de 1 a 4
$vetor = [1, 2, 3, 4];

// Calculando a soma dos elementos do vetor
$soma = array_sum($vetor);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Soma</title>
</head>
<body>
    <h1>Soma dos Elementos do Vetor</h1>
    <p>A soma de todos os elementos do vetor [1, 2, 3, 4] é: <?php echo $soma; ?></p>
</body>
</html>
