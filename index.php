<?php
    session_start();

    if(!isset($_SESSION['usuario'])){
        header('Location: formularios/autorizacion/login.html');
        exit;
    }

    require_once 'php/conexion/conexion.php';
    $conexion = new Connection();
    $con = $conexion->openConnection();

    $usuarioActual=$_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <link rel="stylesheet" href="css/panel.css">
</head>
<body>
    <header class="barra-superior">
        <div>
            <h3>PlataformaOnline_DiegoJaimes</h3>
            <p> Usuario conectado: <span class="usuario"><?php echo htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8')?></span></p>
        </div>
        <form action="php/conexion/cerrar.php">
            <button type=submit class="cerrar">Cerrar Sesión</button>
        </form>
    </header>
    <main class="principal">
        <h4>Bienvenido al panel de control de la Plataforma</h4>
        <p>Selecciona la tabla</p>
    </main>
</body>
</html>