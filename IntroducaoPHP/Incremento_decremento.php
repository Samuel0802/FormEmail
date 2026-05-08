<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    echo "<h3>Pós-incremento</h3>";

    $a = 5;
    echo "Deve ser 5: " . $a++ . "<br>";
    echo "Deve ser 6:" . $a . "<br>";

    echo "<h3>Pré-incremento</h3>";

    $b = 10;
    echo "Deve ser 11: " . ++$b . "<br>";
    echo "Deve er 11: " . $b . "<br>";

    echo "<h3>Pós-decremento</h3>";
    $c = 10;
    echo "Tinha 10 unidades: " . $c-- . "<br>";
    echo "Agora tem 9 unidades: " . $c . "<br>";

    echo "<h3>Pre-decremento</h3>";
    $d = 15;
    echo "Deve ser 14: " . --$d . "<br>";
    echo "Deve ser 14: " . $d . "<br>";

    ?>

</body>

</html>