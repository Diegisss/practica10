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
    $consulta = "SELECT table_name, string_agg(privilege_type, ', ') AS privilegios FROM information_schema.table_privileges WHERE grantee = CURRENT_USER AND table_schema = 'public' GROUP BY table_name ORDER BY table_name";
    $stm = $con->query($consulta);
    $tablas = $stm->fetchAll(PDO::FETCH_ASSOC);

    $tablaSeleccionada = $_POST['tabla'] ?? null;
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
        <p>Se muestran las tablas u objetos de informacion de acuerdo a los permisos asignados a la cuenta segun el esquema de seguridad</p>
        <?php if(!$tablaSeleccionada): ?>
            <form action="index.php" method="post">
                <?php foreach ($tablas as $filas): ?>
                    <button type="submit" name="tabla" value="<?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>" class="cerrar">
                        <?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>
                    </button>
                <?php endforeach; ?>
            </form>
        <?php endif ?>
    </main>
</body>
</html>