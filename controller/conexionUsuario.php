<?php 

$usuario0 = "root";
$clave0 = "";
$nombreBD0 = "legendarymotorsdb";

try {
    $conexion = new PDO('mysql:host=localhost;dbname=' .$nombreBD0, $usuario0, $clave0);
    //echo'<script>alert("Conexion exitosa")</script>';
} catch (Exception $error) {
    echo "Error en conexión con base de datos".$error->getMessage();
}
?>