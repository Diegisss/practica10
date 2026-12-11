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
                    echo "<p class='alerta-error'><strong>Error al actualizar:</strong> El correo electrónico no tiene un formato válido (ej. Diego12@gmail.com).</p>";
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
                    echo "<p class='alerta-exito'>Registro actualizado correctamente.</p>";
                }
                $idSeleccionado = '';
            }
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            if ($e->getCode() === '23505') {
                if (strpos($msg, 'unico_curso_numorden') !== false) {
                    echo "<p class='alerta-error'><strong>Error al actualizar:</strong> Ese curso ya tiene una lección con ese número de orden (<strong>numorden</strong>). Elige otro número.</p>";
                } elseif (strpos($msg, 'correo_elec') !== false) {
                    echo "<p class='alerta-error'><strong>Error al actualizar:</strong> Ese correo electrónico ya está registrado por otro usuario.</p>";
                } else {
                    echo "<p class='alerta-error'><strong>Error al actualizar:</strong> Ya existe un registro con esa llave primaria (ID duplicado).</p>";
                }
            } elseif ($e->getCode() === '23503') {
                echo "<p class='alerta-error'><strong>Error al actualizar:</strong> No se puede cambiar o relacionar el dato porque viola una llave foránea.</p>";
            } elseif ($e->getCode() === '23514') {
                echo "<p class='alerta-error'><strong>Error al actualizar:</strong> Algún dato no cumple con el formato o rango permitido.</p>";
            } elseif ($e->getCode() === '42501') {
                echo "<p class='alerta-error'><strong>Error al actualizar:</strong> No tienes permisos suficientes para modificar esta tabla.</p>";
            } else {
                echo "<p class='alerta-error'><strong>Error al actualizar:</strong> No se pudo guardar la modificación.</p>";
            }
        }
    } else {
        echo "<p class='alerta-aviso'> Selecciona un registro válido antes de guardar cambios.</p>";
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
        echo "<p class='alerta-error'>Error al obtener el registro a editar.</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM " . $tablaSeleccionada);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='alerta-error'>Error al cargar registros de la tabla.</p>";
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