<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */

if (isset($_POST['insertar'])) {
    $datos = $_POST['campos'] ?? [];

    if (!empty($datos)) {
        try {
            foreach($datos as $clave => $valor){
                $datos[$clave] = trim($valor);
            }

            if (!empty($datos['fecha']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $datos['fecha'])) {
                $partes = explode('-', $datos['fecha']);
                $datos['fecha'] = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
            }

            $datos = array_filter($datos, function ($val) {
                return $val !== '';
            });

            if ($tablaSeleccionada === 'usuario' && !empty($datos['id_usuario'])) {
                $numRegistro = (int) substr($datos['id_usuario'], 5, 4);

                if ($numRegistro < 1 || $numRegistro > 1700) {
                    echo "<p class='alerta-error'><strong>Error al insertar:</strong> El número de registro (últimos 4 dígitos) debe estar entre 0001 y 1700.</p>";
                    $datos = [];
                } else {
                    $totalUsr = (int) $con->query("SELECT COUNT(*) FROM usuario")->fetchColumn();
                    if ($totalUsr >= 1700) {
                        echo "<p class='alerta-aviso'><strong>Límite alcanzado:</strong> Ya existen 1700 usuarios registrados.</p>";
                        $datos = [];
                    }
                }
            }

            /*para validar el correo */
            if ($tablaSeleccionada === 'usuario' && !empty($datos['correo_elec'])) {
                if (!filter_var($datos['correo_elec'], FILTER_VALIDATE_EMAIL)) {
                    echo "<p class='alerta-error'><strong>Error al insertar:</strong> El correo electrónico no tiene un formato válido (ej. Diego12@gmail.com).</p>";
                    $datos = [];
                }
            }

            if(!empty($datos)){
                $columnasAInsertar = array_keys($datos);
                $valoresAInsertar = array_values($datos);

                $camposSQL = implode(', ', $columnasAInsertar);
                $placeholders = implode(', ', array_fill(0, count($columnasAInsertar), '?'));

                $sql = "INSERT INTO $tablaSeleccionada ($camposSQL) VALUES ($placeholders)";
                $stm = $con->prepare($sql);
                $stm->execute($valoresAInsertar);

                echo "<p class='alerta-exito'>Registro insertado correctamente.</p>";
            }
        } catch (PDOException $e) {
            $msg = $e->getMessage();

            if ($e->getCode() === '23505') {
                if (strpos($msg, 'unico_curso_numorden') !== false) {
                    echo "<p class='alerta-error'><strong>Error al insertar:</strong> Ese curso ya tiene una lección con ese número de orden (<strong>numorden</strong>). Elige otro número.</p>";
                } elseif (strpos($msg, 'correo_elec') !== false) {
                    echo "<p class='alerta-error'><strong>Error al insertar:</strong> Ese correo electrónico ya está registrado.</p>";
                } else {
                    echo "<p class='alerta-error'><strong>Error al insertar:</strong> Ya existe un registro con esa llave primaria (ID duplicado).</p>";
                }
            } elseif ($e->getCode() === '23503') {
                echo "<p class='alerta-error'><strong>Error al insertar:</strong> El registro relacionado (llave foránea) no existe.</p>";
            } elseif ($e->getCode() === '23514') {
                echo "<p class='alerta-error'><strong>Error al insertar:</strong> Algún dato no cumple con el formato o rango permitido (restricción CHECK).</p>";
            } elseif ($e->getCode() === '42501') {
                echo "<p class='alerta-error'><strong>Error al insertar:</strong> No tienes permisos suficientes para insertar en esta tabla.</p>";
            } else {
                echo "<p class='alerta-error'>Error al insertar el registro.</p>";
            }
        }
    } else {
        echo "<p class='alerta-aviso'>Completa los campos requeridos antes de insertar.</p>";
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
        echo "<p class='alerta-error'>Error al obtener la estructura de la tabla.</p>";
    }
}

/*Opciones para listas desplegables de llaves foráneas*/
$opcionesUsuarios = [];
$opcionesCategorias = [];
$opcionesInstructores = [];
$opcionesCursos = [];
$opcionesEstudiantes = [];
$idsUsados = [];
$ordenesPorCurso = [];
$totalUsuarios = 0;

if ($tablaSeleccionada === 'usuario') {
    try {
        $totalUsuarios = (int) $con->query("SELECT COUNT(*) FROM usuario")->fetchColumn();
        $idsUsados = $con->query("SELECT id_usuario FROM usuario ORDER BY id_usuario")->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'estudiante') {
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

} elseif ($tablaSeleccionada === 'categoria') {
    try {
        $idsUsados = $con->query("SELECT id_cat FROM categoria ORDER BY id_cat")->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'curso') {
    try {
        $opcionesCategorias = $con->query("SELECT id_cat, nombrecat FROM categoria ORDER BY id_cat")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

    try {
        $opcionesInstructores = $con->query("SELECT id_usuario, especialidad FROM instructor ORDER BY id_usuario")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

    try {
        $idsUsados = $con->query("SELECT id_curso FROM curso ORDER BY LENGTH(id_curso), id_curso")->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {}

} elseif ($tablaSeleccionada === 'leccion') {
    try {
        $opcionesCursos = $con->query("SELECT id_curso, titulocur FROM curso ORDER BY id_curso")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}

    try {
        $idsUsados = $con->query("SELECT id_leccion FROM leccion ORDER BY LENGTH(id_leccion), id_leccion")->fetchAll(PDO::FETCH_COLUMN);

        $resOrden = $con->query("SELECT id_curso, numorden FROM leccion ORDER BY id_curso, numorden")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resOrden as $filaOrd) {
            $ordenesPorCurso[$filaOrd['id_curso']][] = $filaOrd['numorden'];
        }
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