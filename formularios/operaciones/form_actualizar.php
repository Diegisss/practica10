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
                    
                    <?php /*usuario */ ?>

                    <?php elseif ($columna === 'nombre_pila'): ?>
                        <input type="text" id="nombre_pila" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z .]+" maxlength="20" autocomplete="off" required>
                        <div id="reglas-nombre_pila" class="caja-reglas">
                            <p id="r-nom-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                            <p id="r-nom-len"> Entre 1 y 20 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'apellido_pat'): ?>
                        <input type="text" id="apellido_pat" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z .]+" maxlength="15" autocomplete="off" required>
                        <div id="reglas-apellido_pat" class="caja-reglas">
                            <p id="r-pat-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                            <p id="r-pat-len"> Entre 1 y 15 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'apellido_mat'): ?>
                        <input type="text" id="apellido_mat" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z .]+" maxlength="15" autocomplete="off" required>
                        <div id="reglas-apellido_mat" class="caja-reglas">
                            <p id="r-mat-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                            <p id="r-mat-len"> Entre 1 y 15 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'correo_elec'): ?>
                        <input type="text" id="correo_elec" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Z][a-z0-9]*@[a-z0-9.-]+\.[a-z]+" maxlength="25" autocomplete="off" required>
                        <div id="reglas-correo_elec" class="caja-reglas">
                            <p id="r-cor-ini"> Inicia con una letra mayúscula</p>
                            <p id="r-cor-fmt"> Formato válido con @ y dominio (ej. @gmail.com)</p>
                            <p id="r-cor-len"> Máximo 25 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'contrasena'): ?>
                        <input type="password" id="contrasena" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Z][a-z0-9]{5}" minlength="6" maxlength="6" autocomplete="off" required>
                        <button type="button" id="ver" class="btn-ver" onclick="cambiar()">ver</button>
                        <div id="reglas-contrasena" class="caja-reglas">
                            <p id="r-pas-len"> Exactamente 6 caracteres</p>
                            <p id="r-pas-ini"> Inicia con una letra mayúscula</p>
                            <p id="r-pas-min"> Contiene al menos una letra minúscula más</p>
                            <p id="r-pas-num"> Contiene al menos un número (0-9)</p>
                            <p id="r-pas-alfa"> Solo minúsculas y números después de la primera letra</p>
                        </div>

                    <?php /*estudiante */ ?>

                    <?php elseif ($columna === 'carrera'): ?>
                        <select name="campos[<?php echo $columna; ?>]" required>
                            <?php foreach (['Sistemas computacionales', 'Bioquimica', 'Quimica', 'Civil', 'Electromecanica', 'Industrial', 'Turismo', 'Gestion empresarial'] as $opc): ?>
                                <option value="<?php echo $opc; ?>" <?php echo ($valorActual === $opc) ? 'selected' : ''; ?>>
                                    <?php echo $opc; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php elseif ($columna === 'semestre'): ?>
                        <input type="number" id="semestre" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="0" max="12" autocomplete="off" required>
                        <div id="reglas-semestre" class="caja-reglas">
                            <p id="r-sem-rango"> Ingrese el semestre que está cursando (número entero del 0 al 12)</p>
                        </div>
                    
                    <?php /*instructor */ ?>

                    <?php elseif ($columna === 'especialidad'): ?>
                        <input type="text" id="especialidad" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Z][a-z ]*" maxlength="40" autocomplete="off" required>
                        <div id="reglas-especialidad" class="caja-reglas">
                            <p id="r-esp-ini"> Inicia con una letra mayúscula</p>
                            <p id="r-esp-char"> Solo letras minúsculas y espacios después (sin acentos ni ñ)</p>
                            <p id="r-esp-len"> Entre 1 y 40 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'sueldo'): ?>
                        <input type="number" id="sueldo" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="9000" max="35000" autocomplete="off">
                        <div id="reglas-sueldo" class="caja-reglas">
                            <p id="r-sue-rango"> (opcional) por defecto 12000, número entero entre 9000 y 35000</p>
                        </div>

                    <?php /*inscripcion */ ?>

                    <?php elseif ($columna === 'fecha'): ?>
                        <?php
                        $fechaInput = $valSeguro;
                        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', (string)$valorActual)) {
                            $p = explode('-', (string)$valorActual);
                            $fechaInput = $p[2] . '-' . $p[1] . '-' . $p[0];
                        }
                        ?>
                        <input type="date" name="campos[<?php echo $columna; ?>]" value="<?php echo htmlspecialchars($fechaInput, ENT_QUOTES, 'UTF-8'); ?>" required>

                    <?php elseif ($columna === 'estado_actual'): ?>
                        <input type="number" id="estado_actual" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="0" max="100" autocomplete="off" required>
                        <div id="reglas-estado_actual" class="caja-reglas">
                            <p id="r-est-rango"> Número entero entre 0 y 100 (avance del estudiante)</p>
                        </div>

                    <?php elseif ($columna === 'nota_calificacion'): ?>
                        <input type="number" id="nota_calificacion" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="0" max="100" autocomplete="off" required>
                        <div id="reglas-nota_calificacion" class="caja-reglas">
                            <p id="r-not-rango"> Número entero entre 0 y 100 (70-100 aprobatoria, 0-69 reprobatoria)</p>
                        </div>

                    <?php /*categoria */ ?>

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
                    
                    <?php elseif ($columna === 'nombrecat'): ?>
                        <input type="text" id="nombrecat" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z ]+" maxlength="50" autocomplete="off" required>
                        <div id="reglas-nombrecat" class="caja-reglas">
                            <p id="r-ncat-char"> Solo letras (sin acentos ni ñ) y espacios</p>
                            <p id="r-ncat-len"> Entre 1 y 50 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'descripcion'): ?>
                        <input type="text" id="descripcion" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z0-9 ]+" maxlength="100" autocomplete="off" required>
                        <div id="reglas-descripcion" class="caja-reglas">
                            <p id="r-desc-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                            <p id="r-desc-len"> Entre 1 y 100 caracteres</p>
                        </div>

                    <?php /*curso */ ?>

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

                    <?php elseif ($columna === 'titulocur'): ?>
                        <input type="text" id="titulocur" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z ]+" maxlength="60" autocomplete="off" required>
                        <div id="reglas-titulocur" class="caja-reglas">
                            <p id="r-tcur-char"> Solo letras (sin acentos ni ñ) y espacios</p>
                            <p id="r-tcur-len"> Entre 1 y 60 caracteres</p>
                        </div>
                    
                    <?php elseif ($columna === 'costo'): ?>
                        <input type="number" id="costo" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="1500" max="4200" autocomplete="off" required>
                        <div id="reglas-costo" class="caja-reglas">
                            <p id="r-cos-rango"> Número entero entre 1500 y 4200</p>
                        </div>

                    <?php elseif ($columna === 'duracion'): ?>
                        <select name="campos[<?php echo $columna; ?>]" required>
                            <?php foreach ([30, 40, 60, 75, 90, 120] as $horas): ?>
                                <option value="<?php echo $horas; ?>" <?php echo ((int)$valorActual === $horas) ? 'selected' : ''; ?>>
                                    <?php echo $horas; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php /*leccion */ ?>

                    <?php elseif ($columna === 'titulolecci'): ?>
                        <input type="text" id="titulolecci" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z0-9 ]+" maxlength="60" autocomplete="off" required>
                        <div id="reglas-titulolecci" class="caja-reglas">
                            <p id="r-tlec-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                            <p id="r-tlec-len"> Entre 1 y 60 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'contenido'): ?>
                        <input type="text" id="contenido" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="[A-Za-z0-9 ]+" maxlength="80" autocomplete="off" required>
                        <div id="reglas-contenido" class="caja-reglas">
                            <p id="r-cont-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                            <p id="r-cont-len"> Entre 1 y 80 caracteres</p>
                        </div>

                    <?php elseif ($columna === 'id_leccion'): ?>
                        <input type="text" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" pattern="LEC[1-9][0-9]?" maxlength="5" title="Debe iniciar con LEC en mayúsculas seguido de un número del 1 al 99" required>

                    <?php elseif ($columna === 'numorden'): ?>
                        <input type="number" id="numorden" name="campos[<?php echo $columna; ?>]" value="<?php echo $valSeguro; ?>" min="1" max="99" autocomplete="off" required>
                        <div id="reglas-numorden" class="caja-reglas">
                            <p id="r-ord-rango"> Número entero entre 1 y 99 (sin repetir en el mismo curso)</p>
                        </div>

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