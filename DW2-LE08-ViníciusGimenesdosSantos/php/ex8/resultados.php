<?php
// Criando a matriz com dois arrays
$matriz = [
    [1],  // Primeiro array
    [2]   // Segundo array
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Matriz</title>
</head>
<body>
    <h1>Elementos da Matriz</h1>
    <p>A matriz contém os seguintes arrays:</p>

    <?php
    // Utilizando foreach para exibir cada linha da matriz
    foreach ($matriz as $linha) {
        echo "<pre>";
        print_r($linha);
        echo "</pre>";
    }
    ?>

</body>
</html>
