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
            foreach ($datosNuevos as $clave => $valor) {
                $datosNuevos[$clave] = trim($valor);
            }

            if ($tablaSeleccionada === 'usuario' && !empty($datosNuevos['correo_elec'])) {
                if (!filter_var($datosNuevos['correo_elec'], FILTER_VALIDATE_EMAIL)) {
                    echo "<p><strong>Error al actualizar:</strong> El correo electrónico no tiene un formato válido (ej. Diego12@gmail.com).</p>";
                    $datosNuevos = [];
                }
            }

            if(!empty($datosNuevos)){
                if (!empty($datosNuevos['fecha']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $datosNuevos['fecha'])) {
                    $partes = explode('-', $datosNuevos['fecha']);
                    $datosNuevos['fecha'] = $partes[2] . '-' . $partes[1] . '-' . $partes[0];
                }

                $setCampos = [];
                $valores = [];
                foreach ($datosNuevos as $col => $val) {
                    $setCampos[] = "$col = ?";
                    $valores[] = ($val === '') ? null : $val;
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
                    $filaMeta = $stmMeta->fetch(PDO::FETCH_ASSOC);
                    if ($filaMeta !== false) {
                        $pkGen = array_keys($filaMeta)[0];
                        $valores[] = $idParaWhere;
                        $sql = "UPDATE $tablaSeleccionada SET " . implode(', ', $setCampos) . " WHERE $pkGen = ?";
                    }
                }

                if (isset($sql)) {
                    $stm = $con->prepare($sql);
                    $stm->execute($valores);
                    echo "<p>Registro actualizado correctamente.</p>";
                }
                $idSeleccionado = '';
            }
        } catch (PDOException $e) {
            echo "<p>Error al actualizar el registro: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        }
    }
}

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
            $filaMeta = $stmMeta->fetch(PDO::FETCH_ASSOC);
            if ($filaMeta !== false) {
                $pkGen = array_keys($filaMeta)[0];
                $stm = $con->prepare("SELECT * FROM $tablaSeleccionada WHERE $pkGen = ?");
                $stm->execute([$idSeleccionado]);
            }
        }

        if (isset($stm)) {
            $registroAEditar = $stm->fetch(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        echo "<p>Error al obtener el registro a editar.</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Error al cargar registros de la tabla.</p>";
}
/*lista desplegable para mis llaves foraneas*/
$opcionesCategorias = [];
$opcionesInstructores = [];
$opcionesCursos = [];

if ($tablaSeleccionada === 'curso') {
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
}
?>