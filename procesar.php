<?php

//1.Verificamos si los datos vienen realmente a través del método POST
if ($_SERVER ["REQUEST_METHOD"] = "POST") {

    //Recogemos las variables del formulario en variables php
    $nombre = $_POST ["cliente"];
    $email= $_POST ["email"];
    $telefono= $_POST ["telefono"];
    $modelo_movil= $_POST ["modelo-telefono"];
    $problema= $_POST ["problema"]; 
}

//2. Datos de configuración para la conexión con la base de datos
$servidor = "localhost"; 
$usuario =  "root";
$clave = "";
$bd = "fixmytech_bd"; //Todo esto son como las credenciales para poder acceder

//3. Utilizamos el conector universal PDO
$conexion = new PDO ("mysql:host=$servidor;dbname=$bd;charset=utf8mb4", $usuario, $clave);


//Preparo la consula para la conexion de datos
$consulta = $conexion ->prepare ("INSERT INTO reparaciones (cliente, email, telefono, modelo, problema) VALUES ('$nombre', '$email', '$telefono', '$modelo_movil', '$problema') "); //El ide lo genera automáticamente y la fehca le hemos dicho en phpmyadmin que también la imprima automáticamente. 


$consulta->execute(); 

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix My Tech</title>
    <link rel="stylesheet" href="estilos.css">

</head>
<body>
    <header class="header-principal">
         <div class="logo">
                🛠 FIX MY TECH
        </div>
        <nav class="menu">
            <a href="">INICIO</a>
            <a href="">TARIFAS</a>
            <a href="">SERVICIOS</a>
            <a href="#contacto" class = "boton-contacto">CONTACTO</a>
        </nav>
    </header>

    <section id= "contacto" class="seccion-contacto-enviado">

        <div class="contenedor-formulario-enviado">

            <h2>SOLICITUD DE REPARACIÓN ENVIADA</h2>

            <p><strong>Nombre: </strong><?php echo $nombre ?></p>
            <p><strong>Email: </strong><?php echo $email ?></p>
            <p><strong>Telefono: </strong><?php echo $telefono ?></p>
            <p><strong>Modelo: </strong><?php echo $modelo_movil ?></p>
            <p><strong>Problema: </strong><?php echo $problema ?></p>


        </div>

    </section>

    <footer>
        <p>2026 - FIX MY TECH - ALL RIGHTS RESERVED</p>
    </footer>
    
</body>
</html>