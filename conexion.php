<?php

$servidor = "localhost"; 
$usuario = "root";       
$contrasena = "";       
$nombre_bd = "alumnospau";

try {
  
    $dsn = "mysql:host=$servidor;dbname=$nombre_bd;charset=utf8mb4";
    
    
    $pdo = new PDO($dsn, $usuario, $contrasena);
    
   
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
   
    die("❌ Error de Conexión a la Base de Datos: " . $e->getMessage());
}
?>