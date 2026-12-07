<?php
/** @var PDO $con */
/** @var string $tablaSeleccionada */

$registroAEditar = null;
$idSeleccionado = $_POST['id_editar'] ?? '';

if (isset($_POST['btn_actualizar'])) {
    $datosNuevos = $_POST['campos'] ?? [];
    $idParaWhere = $_POST['id_where'] ?? '';

    if (!empty($datosNuevos) && !empty($idParaWhere)) {
        try {
            $setCampos = [];
            $valores = [];
            foreach ($datosNuevos as $col => $val) {
                $setCampos[] = "$col = ?";
                $valores[] = $val;
            }

            /**Posibles casos en las tablas */
            if ($tablaSeleccionada === 'inscripcion') {
                list($estudiante, $curso) = explode('|', $idParaWhere);
                $valores[] = $estudiante;
                $valores[] = $curso;
                $sql = "UPDATE inscripcion SET " . implode(', ', $setCampos) . " WHERE id_usuario_estudiante = ? AND id_curso = ?";

            } elseif ($tablaSeleccionada === 'leccion') {
                $valores[] = $idParaWhere;
                $sql = "UPDATE leccion SET " . implode(', ', $setCampos) . " WHERE id_leccion = ?";

            } elseif ($tablaSeleccionada === 'curso') {
                $valores[] = $idParaWhere;
                $sql = "UPDATE curso SET " . implode(', ', $setCampos) . " WHERE id_curso = ?";

            } elseif (in_array($tablaSeleccionada, ['usuario', 'estudiante', 'instructor', 'administrador'])) {
                $valores[] = $idParaWhere;
                $sql = "UPDATE $tablaSeleccionada SET " . implode(', ', $setCampos) . " WHERE id_usuario = ?";

            } elseif ($tablaSeleccionada === 'categoria') {
                $valores[] = $idParaWhere;
                $sql = "UPDATE categoria SET " . implode(', ', $setCampos) . " WHERE id_cat = ?";

            } else {
                // Caso genérico: saca la primera columna como PK
                $stmMeta = $con->query("SELECT * FROM $tablaSeleccionada LIMIT 1");
                $pkGen = array_keys($stmMeta->fetch(PDO::FETCH_ASSOC))[0];
                $valores[] = $idParaWhere;
                $sql = "UPDATE $tablaSeleccionada SET " . implode(', ', $setCampos) . " WHERE $pkGen = ?";
            }

            $stm = $con->prepare($sql);
            $stm->execute($valores);

            echo "<p>Registro actualizado correctamente.</p>";
            $idSeleccionado = ''; // Limpiamos para volver al paso 1
        } catch (PDOException $e) {
            echo "<p>Error al actualizar el registro: Datos no válidos o faltan permisos.</p>";
        }
    }
}

// 2. Si el usuario eligió un registro para editar, consultamos sus datos actuales
if (!empty($idSeleccionado)) {
    try {
        if ($tablaSeleccionada === 'inscripcion') {
            list($estudiante, $curso) = explode('|', $idSeleccionado);
            $stm = $con->prepare("SELECT * FROM inscripcion WHERE id_usuario_estudiante = ? AND id_curso = ?");
            $stm->execute([$estudiante, $curso]);

        } elseif ($tablaSeleccionada === 'leccion') {
            $stm = $con->prepare("SELECT * FROM leccion WHERE id_leccion = ?");
            $stm->execute([$idSeleccionado]);

        } elseif ($tablaSeleccionada === 'curso') {
            $stm = $con->prepare("SELECT * FROM curso WHERE id_curso = ?");
            $stm->execute([$idSeleccionado]);

        } elseif (in_array($tablaSeleccionada, ['usuario', 'estudiante', 'instructor', 'administrador'])) {
            $stm = $con->prepare("SELECT * FROM $tablaSeleccionada WHERE id_usuario = ?");
            $stm->execute([$idSeleccionado]);

        } elseif ($tablaSeleccionada === 'categoria') {
            $stm = $con->prepare("SELECT * FROM categoria WHERE id_cat = ?");
            $stm->execute([$idSeleccionado]);

        } else {
            $stmMeta = $con->query("SELECT * FROM $tablaSeleccionada LIMIT 1");
            $pkGen = array_keys($stmMeta->fetch(PDO::FETCH_ASSOC))[0];
            $stm = $con->prepare("SELECT * FROM $tablaSeleccionada WHERE $pkGen = ?");
            $stm->execute([$idSeleccionado]);
        }

        $registroAEditar = $stm->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<p>Error al obtener el registro a editar.</p>";
    }
}

// 3. Traemos todas las filas para llenar el <select> del formulario
$filas = [];
try {
    $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Error al cargar registros de la tabla.</p>";
}
?>