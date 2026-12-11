<?php
    session_start();

    if(!isset($_SESSION['usuario'])){
        header('Location: formularios/autorizacion/login.html');
        exit;
    }

    require_once 'php/conexion/conexion.php';
    $conexion = new Connection();
    $con = $conexion->openConnection();

    $usuarioActual = $_SESSION['usuario'];

    $consulta = "SELECT p.table_name, t.table_type, string_agg(p.privilege_type, ', ') AS privilegios FROM information_schema.table_privileges p, information_schema.tables t
                WHERE p.table_name = t.table_name
                AND p.table_schema = t.table_schema
                AND p.grantee = CURRENT_USER
                AND p.table_schema = 'public'
                AND t.table_type = 'BASE TABLE'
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
    <link rel="stylesheet" href="css/restricciones.css">
    <script src="js/num_orden.js" defer></script>
    <script src="js/evento.js" defer></script>
    <script src="js/reglas.js" defer></script>
</head>
<body>
    <header class="barra-superior">
        <div>
            <h3>PlataformaOnline_DiegoJaimes</h3>
            <p> Usuario conectado: <span class="usuario"><?php echo htmlspecialchars($usuarioActual, ENT_QUOTES, 'UTF-8')?></span></p>
        </div>
        <form action="php/conexion/cerrar.php">
            <button type="submit" class="cerrar">Cerrar Sesión</button>
        </form>
    </header>
    <main class="principal">
        <?php if(!$tablaSeleccionada): ?>
            <h4>Bienvenido al panel de control de la Plataforma</h4>
            <p>Se muestran las tablas u objetos de informacion de acuerdo a los permisos asignados a la cuenta segun el esquema de seguridad</p>
            <section>
                <h3>Tablas</h3>
                <?php if(!empty($tablas)): ?>
                    <form action="index.php" method="post" class="grid-objetos">
                        <?php foreach ($tablas as $filas): ?>
                            <button type="submit" name="tabla" value="<?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>" class="btn-tabla">
                                <?php echo htmlspecialchars($filas['table_name'], ENT_QUOTES, 'UTF-8');?>
                            </button>
                        <?php endforeach; ?>
                    </form>
                <?php else: ?>
                    <p>No cuentas con privilegios sobre las tablas</p>
                <?php endif; ?>
            </section>
            <?php if($usuarioActual === 'a24090897'): ?>
                <section>
                    <h3>Auditoria y Esquema de Seguridad</h3>
                    <form action="index.php" method="post" class="grid-objetos">
                        <button type="submit" name="tabla" value="bitacora" class="btn-tabla">
                            Bitácora
                        </button>
                        <button type="submit" name="tabla" value="permisos" class="btn-tabla">
                            Matriz de autorizacion
                        </button>
                    </form>
                </section>
            <?php endif; ?>

        <?php else: ?>
            <?php 
                $listaPermisos = [];
                if ($tablaSeleccionada === 'bitacora' && $usuarioActual === 'a24090897') {
                    $listaPermisos = ['CONSULTAR', 'RECUPERAR'];
                } elseif($tablaSeleccionada === 'permisos' && $usuarioActual === 'a24090897'){
                    $listaPermisos = ['PERMISOS'];
                }
                 else {
                    foreach($todo as $i){
                        if($i['table_name'] === $tablaSeleccionada){
                            $listaPermisos = !empty($i['privilegios']) ? explode(', ', $i['privilegios']) : [];
                            break;
                        }
                    }
                }
                $opcion = $_POST['op'] ?? null;
            ?>

            <div class="cabecera-tabla">
                <form action="index.php" method="post">
                    <button type="submit" class="btn-volver">&larr; Volver al inicio</button>
                </form>

                <div class="estado-objeto">
                    <span>Tabla u Objeto: <strong class="etiqueta-mono"><?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?></strong></span>
                    <?php if($opcion): ?>
                        <span>Operación: <strong class="etiqueta-mono"><?php echo htmlspecialchars($opcion, ENT_QUOTES, 'UTF-8'); ?></strong></span>
                    <?php endif; ?>
                </div>
            </div>

            <p>Operaciones disponibles: </p>
            <form action="index.php" method="post" class="barra-operaciones">
                <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">

                <?php if(!empty($listaPermisos)): ?>
                    <?php foreach ($listaPermisos as $permiso): ?>
                        <button type="submit" class="btn-op <?php echo ($opcion === $permiso) ? 'activo' : ''; ?>" name="op" value="<?php echo htmlspecialchars($permiso, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($permiso, ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p> No cuentas con permisos sobre este objeto </p>
                <?php endif; ?>
            </form>

            <?php if($opcion): ?>
                <?php if(!in_array($opcion, $listaPermisos)): ?>
                    <p>No tienes permiso para ejecutar esta operación sobre este objeto.</p>
                <?php else: ?>
                    <div class="tabla-scroll">
                        <?php
                            switch($opcion){
                                case 'SELECT':
                                    include('php/operaciones/consultar.php');
                                    include('formularios/operaciones/form_consultar.php');
                                    break;
                                case 'UPDATE':
                                    include('php/operaciones/actualizar.php');
                                    include('formularios/operaciones/form_actualizar.php');
                                    break;
                                case 'INSERT':
                                    include('php/operaciones/insertar.php');
                                    include('formularios/operaciones/form_insertar.php');
                                    break;
                                case 'DELETE':
                                    include('php/operaciones/borrar.php');
                                    include('formularios/operaciones/form_borrar.php');
                                    break;
                                case 'CONSULTAR':
                                    include('php/inspeccionar/bitacora.php');
                                    include('formularios/inspeccionar/form_bitacora.php');
                                    break;
                                case 'RECUPERAR':
                                    include('php/inspeccionar/recuperar.php');
                                    include('formularios/inspeccionar/form_recuperar.php');
                                    break;
                                case 'PERMISOS':
                                    include('php/inspeccionar/permisos.php');
                                    include('formularios/inspeccionar/form_permisos.php');
                                    break;
                                default:
                                    echo '<p>Operacion no disponible</p>';
                                    break;
                            }
                        ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif ?>
    </main>
</body>
</html>