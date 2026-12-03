<?php
/**
 * Proyecto Login Logoff Tema 5 - Configuracion de acceso a la base de datos.
 *
 * Archivo de configuración de acceso a la base de datos MariaDB.
 * Permite alternar fácilmente entre el entorno de Explotacion, Clase, Maquina y Casa
 * comentando y descomentando el bloque de constantes correspondiente.
 *
 * @author Juan Rivera Ordóñez
 * @since 09/11/2026
 * @version Última revisión: 03/12/2026
 */

// Zona horaria de la aplicacion: si no es la de Madrid, la establecemos
if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");


// ------------------------------------------------------------------
// CONSTANTES DE CONEXION
// HOST     -> DSN de PDO (servidor y nombre de la base de datos)
// USER     -> usuario de la base de datos
// PASSWORD -> contraseña del usuario de la base de datos
// ------------------------------------------------------------------

// CONF EXPLOTACION

define('HOST', "mysql:host=localhost;dbname=DBJRODWESProyectoLoginLogoffTema5");
define('USER', "userJRODWESProyectoLoginLogoffTema5");
define('PASSWORD', "I5sZbY*qzrd@4qb9");

// CONF CLASE

// define('HOST', "mysql:host=daw201.local.ieslossauces.es;dbname=DBJRODWESProyectoLoginLogoffTema5");
// define('SERVER', "daw201.local.ieslossauces.es");
// define('USER', "userJRODWESProyectoLoginLogoffTema5");
// define('PASSWORD', "paso");

// CONF MAQUINA
// define('HOST', "mysql:host=10.199.8.97;dbname=DBJRODWESProyectoLoginLogoffTema5");
// define('SERVER', "10.199.8.97");
// define('USER', "adminsql");


// CONF CASA

// define('HOST', "mysql:host=192.168.1.108;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "192.168.1.108");
// define('USER', "adminsql");

?>