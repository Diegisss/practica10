<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */

if (isset($_POST['insertar'])) {
    $datos = $_POST['campos'] ?? [];

    if (!empty($datos)) {
        try {
            foreach (['nombre_pila', 'apellido_pat', 'apellido_mat', 'correo_elec', 'contrasena', 'especialidad'] as $campo) {
                if (!empty($datos[$campo])) {
                    $datos[$campo] = ucfirst(strtolower(trim($datos[$campo])));
                }
            }

            foreach (['id_usuario', 'id_usuario_estudiante', 'id_usuario_instructor', 'id_cat', 'id_curso', 'id_leccion'] as $campoId) {
                if (!empty($datos[$campoId])) {
                    $datos[$campoId] = strtoupper(trim($datos[$campoId]));
                }
            }
            if (!empty($datos['fecha']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $datos['fecha'])) {
                $partes = explode('-', $datos['fecha']);
                $datos['fecha'] = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
            }

            $datos = array_filter($datos, function ($val) {
                return $val !== '';
            });

            $columnasAInsertar = array_keys($datos);
            $valoresAInsertar = array_values($datos);

            $camposSQL = implode(', ', $columnasAInsertar);
            $placeholders = implode(', ', array_fill(0, count($columnasAInsertar), '?'));

            $sql = "INSERT INTO $tablaSeleccionada ($camposSQL) VALUES ($placeholders)";
            $stm = $con->prepare($sql);
            $stm->execute($valoresAInsertar);

            echo "<p>Registro insertado correctamente.</p>";
        } catch (PDOException $e) {
            echo "<p>Error al insertar: Llave duplicada, violación de restricción (CHECK/FK) o faltan permisos de INSERT " . $e->getMessage() . "</p>";
        }
    }
}

$columnas = [];
if (!empty($tablaSeleccionada)) {
    try {
        $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada . " LIMIT 1");
        $totalColumnas = $stmt->columnCount();

        for ($i = 0; $i < $totalColumnas; $i++) {
            $meta = $stmt->getColumnMeta($i);
            $columnas[] = $meta['name'];
        }
    } catch (PDOException $e) {
        echo "<p>Error al obtener la estructura de la tabla.</p>";
    }
}

// Opciones para listas desplegables de llaves foráneas
$opcionesUsuarios = [];
$opcionesCategorias = [];
$opcionesInstructores = [];
$opcionesCursos = [];
$opcionesEstudiantes = [];

if ($tablaSeleccionada === 'estudiante') {
    try {
        $opcionesUsuarios = $con->query("SELECT id_usuario, nombre_pila, apellido_pat FROM usuario WHERE id_usuario LIKE 'E%' AND id_usuario NOT IN (SELECT id_usuario FROM estudiante) ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'instructor') {
    try {
        $opcionesUsuarios = $con->query("SELECT id_usuario, nombre_pila, apellido_pat FROM usuario WHERE id_usuario LIKE 'I%' AND id_usuario NOT IN (SELECT id_usuario FROM instructor) ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'administrador') {
    try {
        $opcionesUsuarios = $con->query("SELECT id_usuario, nombre_pila, apellido_pat FROM usuario WHERE id_usuario LIKE 'A%' AND id_usuario NOT IN (SELECT id_usuario FROM administrador) ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'curso') {
    try {
        $opcionesCategorias = $con->query("SELECT id_cat, nombrecat FROM categoria ORDER BY id_cat")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

    try {
        $opcionesInstructores = $con->query("SELECT id_usuario, especialidad FROM instructor ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'leccion') {
    try {
        $opcionesCursos = $con->query("SELECT id_curso, titulocur FROM curso ORDER BY id_curso")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'inscripcion') {
    try {
        $opcionesEstudiantes = $con->query("SELECT id_usuario, carrera FROM estudiante ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

    try {
        $opcionesCursos = $con->query("SELECT id_curso, titulocur FROM curso ORDER BY id_curso")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}
}
?>