<?php

/** @var string $tablaSeleccionada */
/** @var array $filas */
/** @var array|null $registroAEditar */
/** @var string $idSeleccionado */
?>

<?php if ($tablaSeleccionada === 'administrador'): ?>
    <p>La tabla administrador solo contiene su llave primaria (id_usuario). Para modificar los datos de un administrador, actualiza su registro en la tabla <strong>usuario</strong>.</p>
<?php elseif (!empty($filas)): ?>
    <form action="index.php" method="post">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="UPDATE">
        <input type="hidden" name="accion" value="ejecutar">

        <h2>Selecciona el registro que deseas actualizar:</h2>
        <select name="id_editar" required>
            <option value="">Elige un registro</option>
            <?php if ($tablaSeleccionada === 'inscripcion'): ?>
                <?php foreach ($filas as $f): ?>
                    <?php $llave_compuesta = $f['id_usuario_estudiante'] . '|' . $f['id_curso']; ?>
                    <option value="<?php echo htmlspecialchars($llave_compuesta, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo ($idSeleccionado === $llave_compuesta) ? 'selected' : ''; ?>>
                        Alumno: <?php echo htmlspecialchars($f['id_usuario_estudiante'], ENT_QUOTES, 'UTF-8'); ?> - Curso: <?php echo htmlspecialchars($f['id_curso'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($filas as $f): ?>
                    <?php
                    $columnas = array_keys($f);
                    $llave = $columnas[0];
                    $valor = (string)$f[$llave];
                    $extra = isset($columnas[1]) ? ' - ' . (string)$f[$columnas[1]]:'';
                    ?>
                    <option value="<?php echo htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo ($idSeleccionado === $valor) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($valor . $extra, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <button type="submit">Cargar datos</button>
    </form>

    <?php if (!empty($registroAEditar)): ?>
        <hr>
        <form action="index.php" method="post" onsubmit="return confirm('¿Deseas guardar los cambios?');">
            <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="op" value="UPDATE">
            <input type="hidden" name="accion" value="ejecutar">
            <input type="hidden" name="id_where" value="<?php echo htmlspecialchars($idSeleccionado, ENT_QUOTES, 'UTF-8'); ?>">

            <h3>Editando registro:</h3>
            <?php foreach ($registroAEditar as $columna => $valorActual): ?>
                <?php
                $valSeguro = htmlspecialchars((string)$valorActual, ENT_QUOTES, 'UTF-8');
                $esPK = (
                    ($tablaSeleccionada === 'inscripcion' && in_array($columna, ['id_usuario_estudiante', 'id_curso'])) ||
                    ($tablaSeleccionada === 'leccion' && $columna === 'id_leccion') ||
                    ($tablaSeleccionada === 'curso' && $columna === 'id_curso') ||
                    ($tablaSeleccionada === 'categoria' && $columna === 'id_cat') ||
                    (in_array($tablaSeleccionada, ['usuario', 'estudiante', 'instructor', 'administrador']) && $columna === 'id_usuario')
                );
                ?>
                <div>
                    <label><?php echo htmlspecialchars($columna, ENT_QUOTES, 'UTF-8'); ?>:</label><br>

                    <?php if ($esPK): ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" readonly>

                    <?php elseif ($columna === 'id_usuario_instructor'): ?>
                        <?php if (!empty($opcionesInstructores)): ?>
                            <select name="campos[<?php echo $columna; ?>]" required>
                                <?php foreach ($opcionesInstructores as $inst): ?>
                                    <option value="<?php echo htmlspecialchars($inst['id_usuario'], ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo ($valorActual === $inst['id_usuario']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($inst['id_usuario'] . ' - ' . $inst['especialidad'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="I[0-9]{8}" maxlength="9" title="Debe iniciar con mayúscula I seguido de 8 números" required>
                        <?php endif; ?>

                    <?php elseif ($columna === 'nombre_pila'): ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" maxlength="20" required>

                    <?php elseif (in_array($columna, ['apellido_pat', 'apellido_mat'])): ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" maxlength="15" required>

                    <?php elseif ($columna === 'correo_elec'): ?>
                        <input type="email" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" maxlength="25" required>

                    <?php elseif ($columna === 'contrasena'): ?>
                        <input type="password" id="contrasena" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" maxlength="6" required>
                        <button type="button" id="ver" class="btn-ver" onclick="cambiar()">ver</button>

                    <?php elseif ($columna === 'carrera'): ?>
                        <select name="campos[<?php echo $columna; ?>]" required>
                            <?php foreach (['Sistemas computacionales', 'Bioquimica', 'Quimica', 'Civil', 'Electromecanica', 'Industrial', 'Turismo', 'Gestion empresarial'] as $opc): ?>
                                <option value="<?php echo $opc; ?>" <?php echo ($valorActual === $opc) ? 'selected' : ''; ?>>
                                    <?php echo $opc; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php elseif ($columna === 'semestre'): ?>
                        <input type="number" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="0" max="12" required>

                    <?php elseif ($columna === 'sueldo'): ?>
                        <input type="number" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="9000" max="35000">

                    <?php elseif ($columna === 'costo'): ?>
                        <input type="number" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="1500" max="4200" required>

                    <?php elseif ($columna === 'duracion'): ?>
                        <select name="campos[<?php echo $columna; ?>]" required>
                            <?php foreach ([30, 40, 60, 75, 90, 120] as $horas): ?>
                                <option value="<?php echo $horas; ?>" <?php echo ((int)$valorActual === $horas) ? 'selected' : ''; ?>>
                                    <?php echo $horas; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php elseif ($columna === 'numorden'): ?>
                        <input type="number" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="1" max="99" required>

                    <?php elseif ($columna === 'fecha'): ?>
                        <?php
                        $fechaInput = $valSeguro;
                        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', (string)$valorActual)) {
                            $p = explode('-', (string)$valorActual);
                            $fechaInput = $p[2] . '-' . $p[1] . '-' . $p[0];
                        }
                        ?>
                        <input type="date" name="campos[<?php echo $columna; ?>]" value="<?php echo htmlspecialchars($fechaInput, ENT_QUOTES, 'UTF-8'); ?>" required>

                    <?php elseif (in_array($columna, ['estado_actual', 'nota_calificacion'])): ?>
                        <input type="number" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="0" max="100" required>

                    <?php elseif ($columna === 'id_cat'): ?>
                        <?php if (!empty($opcionesCategorias)): ?>
                            <select name="campos[<?php echo $columna; ?>]" required>
                                <?php foreach ($opcionesCategorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['id_cat'], ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo ($valorActual === $cat['id_cat']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['id_cat'] . ' - ' . $cat['nombrecat'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="CAT[0-9]{2}" maxlength="5" title="Debe iniciar con CAT en mayúsculas seguido de 2 números" required>
                        <?php endif; ?>

                    <?php elseif ($columna === 'id_curso'): ?>
                        <?php if (!empty($opcionesCursos)): ?>
                            <select name="campos[<?php echo $columna; ?>]" required>
                                <?php foreach ($opcionesCursos as $cur): ?>
                                    <option value="<?php echo htmlspecialchars($cur['id_curso'], ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo ($valorActual === $cur['id_curso']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cur['id_curso'] . ' - ' . $cur['titulocur'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="C[0-9]{1,2}" maxlength="3" title="Debe iniciar con C mayúscula seguido de 1 o 2 números" required>
                        <?php endif; ?>

                    <?php elseif ($columna === 'id_leccion'): ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="LEC[1-9][0-9]?" maxlength="5" title="Debe iniciar con LEC en mayúsculas seguido de un número del 1 al 99" required>

                    <?php else: ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" required>
                    <?php endif; ?>
                </div>
                <br>
            <?php endforeach; ?>

            <button type="submit" name="btn_actualizar">Guardar cambios</button>
        </form>
    <?php endif; ?>

<?php else: ?>
    <p>No existen registros para esta tabla</p>
<?php endif; ?>