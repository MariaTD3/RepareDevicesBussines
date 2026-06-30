    <?php
    //1. Establecemos las credenciales y datos para la conexion 

    $servidor = "localhost"; //Ubicación del server
    $usuario = "tecnico"; //Usuario con privilegios
    $clave = "1234"; //Clave asignada al usuario técnico
    $bd = "fixmytech_bd"; //Nombre de la base de datos

    //2. Conectarnos con la BD usando el PDO (php data object)
    $conexion = new PDO ("mysql:host=$servidor;dbname=$bd", $usuario, $clave); 


    //3. Preparo la consulta
    $consulta = $conexion->prepare("SELECT * FROM reparaciones ORDER BY fecha_registro ASC"); //ORDER BY le dice que toda la informacion te la ordenen según el campo que queramos. En este caso, como creamos un campo que automáticamente le generaba la fecha de cuando se hizo el registro, le ponemos que lo ordene según la fecha_registro. Y DESC indica que lo haga de forma descendente. 

    //4. Ejecutar la consulta
    $consulta -> execute(); 

    //5. Transformamos las filas de la base3 de datos en un array asociativo que PHP pueda interpretar
    $peticiones = $consulta ->fetchAll(PDO::FETCH_ASSOC); //Esto siginifica que está creando un array con todo. Porque esa es la forma de PHP que tiene para estructurar los datos y así poder interpretarlos. 

    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Técnicos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body> 

    <!-- Aquí empieza la visualización de las peticiones de reparación recibidas en el formulario -->
     <header class="header-principal">
         <div class="logo">
                🛠 FIX MY TECH
        </div>
        <nav class="menu">
            <a href="">INICIO</a>
            <a href="">TARIFAS</a>
            <a href="">SERVICIOS</a>
            <a href="#contacto">CONTACTO</a>
            <a href="#reparaciones" class = "boton-contacto">REPARACIONES</a>
        </nav>
    </header>

    <section id="reparaciones">

    <div class="contenedor-panel">
        <div class="header-panel">
            <h2>PETICIONES DE REPARACIÓN ENTRANTES</h2>

            <span class="contador-peticiones">
            <?php
            echo count($peticiones); 
            ?>
            PETICIONES DE REPARACIÓN
            </span>
        </div>

        <table class="tabla-reparaciones">

        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha Entrada</th>
                <th>Cliente</th>
                <th>Dispositivo</th>
                <th>Descripcion</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            <?php

            //Bucle forecah para recorrer el array y dibujar una final tr por cada fila encontrada en el array de la BD que hemos sacado
            foreach ($peticiones as $trabajo) {

                //FORMATEAR LA FECHA. Porque por defecto nos viene en el formato americano
                //date () formatea al estilo español.
                //strtotime() transforma el texto en tiempo.
                $fecha_formateada = date ("d/m/y", strtotime ($trabajo ['fecha_registro'])); 
                $hora = date (" h:i", strtotime ($trabajo ['fecha_registro'])); 

                echo "<tr>";
                    echo "<td><strong># ". $trabajo ['id']. "</strong></td>"; 
                    
                    echo "<td class='fecha-texto'>📅". $fecha_formateada. "</strong><br>"."<small> ⏱️".$hora."<small></td>"; 
                    
                    //Muestro el nombre del cliente
                    echo "<td>";
                        echo "<strong>". $trabajo ['cliente']."</strong><br>";

                        //Muestro el email del cliente debajo deñ cliente
                        echo "<small style='color:blue'>".$trabajo ['email']."</small><br>";
                    echo "</td>"; 

                    //Muestro el dispositivo
                    echo "<td>". $trabajo['modelo'] ."</td>"; 


                    //Muestro la descripción del problema
                    echo "<td class='descripcion-texto'>".$trabajo ['problema'] . "</td>";
                
                    echo "<td><button class='reparar'>Finalizar reparación</button></td>";

                    echo"</tr>";

            } 

            ?>


        </tbody>

        </table>

    </div>
    </section>
    
</body>
</html>