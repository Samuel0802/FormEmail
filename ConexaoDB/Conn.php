<?php

abstract class Conn{

public string $host = "localhost";
public string $user = "postgres";
public string $pass = "ZyzF4yko";
public string $dbname = "ContatoMsg";
public int $port = 5432;
public object $connect;

public function conectar(){

try {

$this->connect = new PDO('pgsql:host=' . $this->host . ';port=' . $this->port . ';dbname=' .  $this->dbname, $this->user, $this->pass);
   
//echo "Sucesso: Conexão com banco de dados  foi realizado com sucesso.<br>";
return $this->connect;

} catch (\Exception $e) {
  // return false;
}

}

}
?>