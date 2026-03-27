<?php

$host = "localhost";
$user =  "postgres";
$pass = "#";
$dbname = "#";
$port = "5432";

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=" . $dbname, $user, $pass);

   //echo "Sucesso: Conexão com banco de dados  foi realizado com sucesso.<br>";

} catch (\PDOException $err) {
     echo "Error: Conexão com banco de dados não foi realizado com sucesso. Erro gerado" ;
}


