<?php
/**
 * Proyecto Login Logoff Tema 5 - Registro de usuario.
 *
 * Formulario de alta de un nuevo usuario. Valida los datos, comprueba que el codigo de usuario
 * no exista ya en la base de datos, inserta el usuario, lo guarda en la sesion y lo
 * redirige al inicio privado.
 *
 * @author Juan Rivera Ordóñez
 * @since 16/11/2026
 * @version Última revisión: 03/12/2026
 */

// comprueba si el boton cancelar fue pulsado
if (isset($_REQUEST['cancelar'])) {
    // encaso de que si, vuelve al indice
    header("Location: ../indexProyectoLoginLogoffTema5.php");
    exit;
}
require_once '../config/configDBPDO.php'; // Constantes de conexion a la base de datos (HOST, USER, PASSWORD)
require_once '../core/231018libreriaValidacion.php'; // Libreria de validacion de formularios
//Inicializacion de variables
$entradaOK = true; // Variable que nos indica que todo va bien
//Array donde recogemos los mensajes de error
$aError = [
    'usuario' => "",
    'contrasena' => "",
    'descripcion' => ""
];

// ------------------------------------------------------------------
// VALIDACION DEL FORMULARIO
// ------------------------------------------------------------------

// Comprueba si el boton crear fue pulsado
if (isset($_REQUEST["crearUsuario"])) {
    // Validacion de entrada Entrada
    $aError["usuario"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["usuario"], 8, 1, 1);
    // utilizar para la creacion de la contrasena, no la validacion
    $aError["contrasena"] = validacionFormularios::validarPassword($_REQUEST["contrasena"], 32, 4, 2, 1);
    $aError["descripcion"] = validacionFormularios::comprobarAlfaNumerico($_REQUEST["descripcion"], 100, 1, 1);

    // comprobar si las dos contrasena son iguales
    $aError["contrasena"] = $_REQUEST["contrasena"] === $_REQUEST["segundaContrasena"] ? $aError["contrasena"] : "Error al crear la cuenta, las contrasenas no son iguales";

    // Validar espacios en el usuario
    if (preg_match('/\s/', $_REQUEST['usuario'] ?? '')) {
        $aError['usuario'] = "El usuario no puede contener espacios en blanco.";
    }

    // Validar espacios en el password
    if (preg_match('/\s/', $_REQUEST['password'] ?? '')) {
        $aError['password'] = "El password no puede contener espacios en blanco.";
    }

    // Si hay algun mensaje de error, la entrada no es correcta
    foreach ($aError as $value) {
        if (!empty($value)) {
            $entradaOK = false;
        }
    }

    // comprobar que el nombre del usuario no exista en la bases de datos
    try {

        $miDB = new PDO(HOST, USER, PASSWORD); // Conexion PDO con la base de datos

        $sqlSelect = <<<sql
        SELECT * FROM T01_Usuario
        WHERE T01_CodUsuario = :codUsuario
        sql;
        $selectUsuario = $miDB->prepare($sqlSelect);
        // trim elimina espacios antes y despues del texto, saneamiento de datos
        $selectUsuario->execute([
            ':codUsuario' => trim($_REQUEST["usuario"])
        ]);

        if ($selectUsuario->rowCount() != 0) {
            $entradaOK = false;
            $aError['usuario'] = "Error al crear la cuenta, ya existe un usuario con el mismo nombre";
        }
    } catch (PDOException $miExceptionPDO) {
        echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
        echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
        echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
        $entradaOK = false;
        unset($miDB);
    }

// El formulario no se ha enviado nunca
}else {
    $entradaOK = false;
}

// ------------------------------------------------------------------
// TRATAMIENTO: ALTA DEL USUARIO EN LA BASE DE DATOS
// ------------------------------------------------------------------

// si los datos estan bien,
if ($entradaOK) {
    //Inicia la sesion
    session_start();

    //insertamos los datos del usuario
    $insertarUsuario = $miDB->prepare(<<<sql
    INSERT INTO T01_Usuario (T01_CodUsuario, T01_Password, T01_DescUsuario, T01_FechaHoraUltimaConexion, T01_NumConexiones, T01_Perfil)
    VALUES (:usuario, SHA2(:contrasena, 256), :descripcion, NOW(), 1, 'usuario')
    sql);
    // La contraseña se guarda como SHA2(usuario + contraseña)
    $insertarUsuario->execute([
        ':usuario' => $_REQUEST["usuario"],
        ':contrasena' => $_REQUEST["usuario"] . $_REQUEST["contrasena"],
        ':descripcion' => $_REQUEST["descripcion"]
    ]);

    //volvemos a ejecutar el select del usuario para recoger sus datos y añadirlos a la sesion
    $selectUsuario->execute([
        ':codUsuario' => trim($_REQUEST["usuario"])
    ]);

    //recogemos usuario
    $aUsuario = $selectUsuario->fetch(); // Array con los datos del usuario recien creado
    // Guardamos en la sesion los datos requeridos para la vista privada
    $_SESSION['usuarioJRODWESLoginLogoffTema5'] = $aUsuario;

    // Cerramos conexion y redirigimos al area privada
    unset($miDB);
    header("Location: ./inicioPrivado.php");
    exit;
}
//Cerramos conexion si la entrada es false
unset($miDB);

// Mostrar formulario de registro
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Registro </title>
    <link rel="stylesheet" href="../webroot/css/style.css">

</head>

<body>
    <header>
        <h1>Proyecto Login Logoff Tema 5</h1>
        <h2> Registro </h2>

    </header>

    <main>
        <div class="container">

            <h3>Registrate </h3>
            <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" name="formulario" novalidate>
                <table class="formularioUsuario">

                    <tr>
                        <th><label for="usuario">Usuario:</label></th>
                        <td><input type="text" name="usuario" id="usuario" value="<?php echo !empty($_REQUEST["usuario"]) && empty($aError["usuario"]) ? $_REQUEST["usuario"] : '' ?>" />
                        </td>
                        <?php echo !empty($aError["usuario"]) ? "<td><span style='color:red;'>" . $aError['usuario'] . "</span></td>" : '<td></td>' ?>
                    </tr>

                    <tr>
                        <th><label for="contrasena">Contraseña:</label></th>
                        <td><input type="password" name="contrasena" id="contrasena" value="<?php echo !empty($_REQUEST["contrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["contrasena"] : '' ?>" />
                        </td>
                        <?php echo !empty($aError["contrasena"]) ? "<td><span style='color:red;'>" . $aError['contrasena'] . "</span></td>" : '' ?>
                    </tr>

                    <tr>
                        <th><label for="segundaContrasena">Reescribir Contraseña:</label></th>
                        <td><input type="password" name="segundaContrasena" id="segundaContrasena" value="<?php echo !empty($_REQUEST["segundaContrasena"]) && empty($aError["contrasena"]) ? $_REQUEST["segundaContrasena"] : '' ?>" />
                        </td>
                    </tr>

                    <tr>
                        <th><label for="descripcion">Descripcion:</label></th>
                        <td><input type="text" name="descripcion" id="descripcion" value="<?php echo !empty($_REQUEST["descripcion"]) ? $_REQUEST["descripcion"] : '' ?>" />
                        </td>
                        <?php echo !empty($aError["descripcion"]) ? "<td><span style='color:red;'>" . $aError['descripcion'] . "</span></td>" : '' ?>
                    </tr>

                </table>

                <br/>

                <input type="submit" name="crearUsuario" id="crearUsuario" class="btn btn-login" value="Crear Usuario" />
                <input type="submit" name="cancelar" id="cancelar" class="btn btn-cancelar" value="Cancelar" />

                <br />
            </form>


        </div>


    </main>

    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <a href="https://github.com/juanrivord/JRODWESProyectoLoginLogoffTema5" target="_blank"><img src="../webroot/images/github.png" alt="Imagen de github"></a>
            <a href="../indexProyectoLoginLogoffTema5.php"><img src="../webroot/images/casita.png" alt="Imagen de una casita"></a>
        </address>
    </footer>

</body>

</html>