<?php
/** @var PDO $con */
/** @var array $tablas */

$usuarioActual = $_SESSION['usuario'] ?? '';

if ($usuarioActual !== 'a24090897') {
    echo "<p>Acceso denegado. Solo el administrador puede gestionar permisos.</p>";
    return;
}

$usuariosMatriz = ['usuario1', 'usuario2'];

$tablasMatriz = [];
foreach ($tablas as $filaTabla) {
    $tablasMatriz[] = $filaTabla['table_name'];
}

$privilegios = [
    'SELECT' => 'Consulta',
    'INSERT' => 'Inserción',
    'UPDATE' => 'Modificación',
    'DELETE' => 'Eliminación'
];

$mensajePermisos = '';
$claseAlerta = 'alerta-error';

if (isset($_POST['guardar_permisos'])) {
    $marcados = $_POST['perm'] ?? [];

    try {
        $con->beginTransaction();

        foreach ($usuariosMatriz as $u) {
            foreach ($tablasMatriz as $t) {
                $con->exec("REVOKE SELECT, INSERT, UPDATE, DELETE ON $t FROM $u");

                $conceder = [];
                foreach ($privilegios as $sqlPriv => $etiqueta) {
                    if (isset($marcados[$u][$t][$sqlPriv])) {
                        $conceder[] = $sqlPriv;
                    }
                }

                if (!empty($conceder)) {
                    $listaPrivs = implode(', ', $conceder);
                    $con->exec("GRANT $listaPrivs ON $t TO $u");
                }
            }
        }

        $con->commit();
        $mensajePermisos = "Permisos actualizados correctamente.";
        $claseAlerta = 'alerta-exito';
    } catch (PDOException $e) {
        if ($con->inTransaction()) {
            $con->rollBack();
        }
        $mensajePermisos = "Error al actualizar permisos: " . $e->getMessage();
        $claseAlerta = 'alerta-error';
    }
}

$permisosActuales = [];

try {
    $stm = $con->prepare("
        SELECT grantee, table_name, privilege_type
        FROM information_schema.role_table_grants
        WHERE grantee IN ('usuario1', 'usuario2')
          AND table_schema = 'public'
          AND table_name <> 'bitacora'
          AND privilege_type IN ('SELECT', 'INSERT', 'UPDATE', 'DELETE')
    ");
    $stm->execute();

    while ($fila = $stm->fetch(PDO::FETCH_ASSOC)) {
        $u = $fila['grantee'];
        $t = $fila['table_name'];
        $p = $fila['privilege_type'];
        $permisosActuales[$u][$t][$p] = true;
    }
} catch (PDOException $e) {
    $mensajePermisos = "Error al leer permisos: " . $e->getMessage();
}
?>