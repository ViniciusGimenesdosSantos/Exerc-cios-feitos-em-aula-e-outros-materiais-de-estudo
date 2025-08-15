<?php
// Definindo o vetor com os valores 5, -10, -15
$numeros = [5, -10, -15];

// Encontrando o maior elemento do vetor
$maior = max($numeros);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Maior Elemento</title>
</head>
<body>
    <h1>Maior Elemento do Vetor</h1>
    <p>O vetor contém os valores: [5, -10, -15]</p>
    <p>O maior elemento do vetor é: <?php echo $maior; ?></p>
</body>
</html>
