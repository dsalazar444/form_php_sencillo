<?php

//Datos para conexion con bd
$host = "localhost";
$db = "usuario"; //Nombre de bd
$user = "root";
$pass = ""; //Contraseña del user

try {
    //Creamos capa de acceso a bd, para conectarnos a ella
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    //Para configurar el manejo de errores para PDO. Que lance excepciones, si algo falla
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error conexión: " . $e->getMessage());
}

//Manejo de data mandada por forms
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty($_POST["nombre"])){
        die("Nombre obligatorio");
    }

    //Obtenemos datos del html. Indicamos al navegador que lo muestre como texto, que no lo ejecute.
    $nombre = htmlspecialchars($_POST["nombre"]);

    //Consulta sql
    $sql = "INSERT INTO registrados (nombre) VALUES (:nombre)";
    
    //enviamos consulta a MySQL, este la analiza y ve que hay un placeholder
    $stmt = $pdo->prepare($sql);

    //Atamos var a placeholder
    $stmt->bindParam(":nombre", $nombre); 

    //Ejecutamos consulta
    $stmt->execute();

    echo "<h3>Usuario $nombre guardado con exito</h3>"; //Imprime en el html
}
?>