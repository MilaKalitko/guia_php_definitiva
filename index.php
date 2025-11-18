<?php
// Incluye el archivo de conexión
include('conexion.php');
// Establece la conexión a la BD
conectar();
global $con; // Aseguramos acceso a la variable de conexión

// Función para generar el menú dinámico
function generarMenuDinamico($conn) {
    $menuHtml = '<li><a href="index.php">Inicio</a></li>';
    
    // Consulta SQL para obtener los ítems del menú desde la BD
    $sql = mysqli_query($conn, "SELECT nombre, modulo FROM menu ORDER BY id ASC");
    
    if($sql) {
        // Itera sobre los resultados y genera los enlaces del menú
        while($r = mysqli_fetch_array($sql)) {
            // Genera el enlace con el parámetro 'modulo'
            $menuHtml .= '<li><a href="index.php?modulo='.$r['modulo'].'">'.$r['nombre'].'</a></li>';
        }
    } else {
        // Mensaje de error si la consulta falla
        $menuHtml .= '<li>Error al cargar menú: '.mysqli_error($conn).'</li>';
    }

    return $menuHtml;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía PHP UCP 2025</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>
<body>
    <div id="consola"></div>
    <nav>
        <ul>
            <?php
            // Llama a la función para generar el menú dinámico
            echo generarMenuDinamico($con);
            ?>
        </ul>
    </nav>
    <header>
        <br>
        <h1>Guía Completa de PHP</h1>
    </header>
    <main>
        <?php
        // Verifica si se ha solicitado un módulo específico
        if(!empty($_GET['modulo']))
        {
            $modulo = 'modulos/'.$_GET['modulo'].'.php';
            // Incluye el archivo del módulo si existe
            if (file_exists($modulo)) {
                echo '<h2>Ejecutando: ' . htmlspecialchars($_GET['modulo']) . '</h2>';
                include($modulo);
            } else {
                echo '<h1>Módulo no encontrado: ' . htmlspecialchars($_GET['modulo']) . '</h1>';
            }
        }
            else
            {
               echo "<h1>Bienvenido a la Guía de PHP.</h1>";
               echo "<p>Seleccione un ejercicio del menú de navegación superior para comenzar.</p>";
            }
        ?>
    </main>
    <footer>
        <p>&copy; 2025 Guía PHP. Conexión establecida. Desarrollado para UCP.</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php
// Desconecta la BD al final del script
desconectar();
?>