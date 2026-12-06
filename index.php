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
    $consulta = "SELECT p.table_name, t.table_type, string_agg(p.privilege_type, ', ') AS privilegios FROM information_schema.table_privileges p, information_schema.tables t
                WHERE p.table_name = t.table_name
                AND p.table_schema = t.table_schema
                AND P.grantee = CURRENT_USER
                AND P.table_schema = 'public'
                AND p.table_name <> 'bitacora'
                AND p.privilege_type IN('SELECT', 'INSERT', 'DELETE', 'UPDATE')
                GROUP BY p.table_name, t.table_type ORDER BY p.table_name";

    $stm = $con->query($consulta);
    $todo = $stm->fetchAll(PDO::FETCH_ASSOC);

    $tablas = [];
    $vistas = [];

    foreach($todo as $objeto){
        if($objeto['table_type'] === 'BASE TABLE'){$tablas[] = $objeto;}
        elseif($objeto['table_type'] === 'VIEW'){$vistas[] = $objeto;}
    }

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
            <section>
                <?php if(!empty($tablas)): ?>
                    <form action="index.php" method="post">
                        <?php foreach ($tablas as $filas): ?>
                            <button type="submit" name="tabla" value="<?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>" class="cerrar">
                                <?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>
                            </button>
                        <?php endforeach; ?>
                    </form>
                <?php else: ?>
                    <p>No cuentas con privilegios sobre las tablas</p>
                <?php endif; ?>
            </section>
            <section>
                <?php if(!empty($vistas)): ?>
                    <form action="index.php" method="post">
                        <?php foreach ($vistas as $filas): ?>
                            <button type="submit" name="vistas" value="<?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>" class="cerrar">
                                <?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </button>
                        <?php endforeach; ?>
                    </form>
                <?php else: ?>
                    <p> No cuentas con privilegios sobre las vistas </p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <form action="index.php" method="post">

            </form>
        <?php endif ?>
    </main>
</body>
</html>