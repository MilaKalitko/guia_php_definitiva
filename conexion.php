<?php
/**
 * Archivo: conexion.php
 * Descripción: Contiene las funciones para conectar y desconectar de la base de datos MySQL.
 * * NOTA: Configura los parámetros de conexión ("localhost", "root", "", "ucp2025")
 * antes de ejecutar.
 */

function conectar()
{
	global $con;
	// Parámetros de conexión: HOST, USUARIO, CLAVE, BD_NOMBRE
	$con = mysqli_connect("localhost","root","","ucp2025");
		/* comprobar la conexión */
		if (mysqli_connect_errno()) 
		{
		    // Si falla la conexión, muestra el error y termina la ejecución
		    printf("Falló la conexión: %s\n", mysqli_connect_error());
		    exit();
		}
			else
			{
				// Configura el conjunto de caracteres a UTF-8 para soporte de acentos
				$con -> set_charset("utf8");
				$ret=true;
			}
		
	return $ret;
}
function desconectar()
{
	global $con;
	// Cierra la conexión a la base de datos
	if (isset($con) && $con) {
	    mysqli_close($con);
	}
}
?>