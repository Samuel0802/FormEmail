<?php
echo "Como converter variável com PHP";

// Exemplo 1
$num = "25";

$num_int = (int) $num;
$result = $num_int + 10;

echo $result;

echo "<br><br><hr><br><br>";

// Exemplo 2
$result_2 = "2";
echo "Resultado exemplo 2:" . $result_2 . "<br>";

$result_3 = $result_2 + 1;

echo "Resultado exemplo 2:" . $result_3 . "<br>";


echo "<br><br><hr><br><br>";

//Exemplo 3

echo "Converter variavel int para float";

$result_4 = 11;
var_dump($result_4);

$result_5 = intval($result_4);

echo "<br>Resultado exemplo 4:" . $result_4 . "<br>";
var_dump($result_5);

echo "<br><br><hr><br><br>";

echo "Converter variavel de float para int<br><br>";

$result_6 = 7.50;
var_dump($result_6);

$result_7 = (int) $result_6;

echo "resultado exemplo:" . $result_7 . "<br>";

var_dump($result_7);

?>