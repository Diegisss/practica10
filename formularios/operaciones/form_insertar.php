<?php
/** @var string $tablaSeleccionada */
/** @var array $columnas */
?>

<h2>Insertar nuevo registro en la tabla: <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if($tablaSeleccionada === 'usuario'): ?>
    <p><strong>Tabla Usuario:</strong> <?php echo $totalUsuarios; ?> / 1700 usuarios registrados.</p>
<?php endif; ?>

<?php if ($tablaSeleccionada === 'leccion'): ?>
    <p><strong>Nota:</strong> El <strong>id_leccion</strong> es unico (<code>LEC1</code> a <code>LEC99</code>, sin cero a la izquierda) y no se repite entre cursos, ademas el número de lección dentro de cada curso se controla con <strong>numorden</strong> (único por curso), en título y contenido usa solo letras, números y espacios (sin acentos ni signos).</p>
<?php endif; ?>
<br>

<?php if (!empty($idsUsados)): ?>
    <div class="ids-usados">
        <strong>IDs ya usados en <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>:</strong>
        <?php echo htmlspecialchars(implode(', ', $idsUsados), ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<br>

<?php if (!empty($columnas)): ?>
    <?php $sinOpciones = false; ?>
    <form action="index.php" method="post">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="INSERT">
        <input type="hidden" name="accion" value="ejecutar">

        <?php foreach ($columnas as $col): ?>
            <div>
                <label><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>:</label><br>

                <?php if ($col === 'id_usuario'): ?>
                    <?php if (in_array($tablaSeleccionada, ['estudiante', 'instructor', 'administrador'])): ?>
                        <?php if(!empty($opcionesUsuarios)): ?>
                            <select name="campos[<?php echo $col; ?>]" required>
                                <option value="">-- Selecciona un usuario --</option>
                                <?php foreach ($opcionesUsuarios as $u): ?>
                                    <option value="<?php echo htmlspecialchars($u['id_usuario'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($u['id_usuario'] . ' - ' . $u['nombre_pila'] . ' ' . $u['apellido_pat'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: 
                            $sinOpciones = true; ?>
                            <p>No se pueden ingresar mas registros en <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8');?>:
                            no hay usuarios disponibles de este tipo en la tabla <strong>usuario</strong>. Registra primero uno en la tabla padre <strong>(usuario)</strong>.
                            </p>
                        <?php endif; ?>
                    <?php else: ?>
                        <input type="text" id="id_usuario" name="campos[<?php echo $col; ?>]" pattern="[EIA][0-9]{2}09[0-9]{4}" maxlength="9" placeholder="Ej. E24090897" autocomplete="off" required>
                        <div id="reglas-id_usuario" class="caja-reglas">
                            <p id="r-rol"> Inicia con E (Estudiante), I (Instructor) o A (Admin)</p>
                            <p id="r-anio"> 2 dígitos del año de ingreso (ej. 24, 23, 22, 25, 26)</p>
                            <p id="r-plantel"> Número de plantel fijo: 09</p>
                            <p id="r-registro"> 4 dígitos de registro entre 0001 y 1700</p>
                            <hr>
                            <p id="preview-id_usuario" class="preview-id">Desglose: escribe tu matrícula...</p>
                        </div>
                    <?php endif; ?>

                <?php elseif ($col === 'id_usuario_instructor'): ?>
                    <?php if (!empty($opcionesInstructores)): ?>
                        <select name="campos[<?php echo $col; ?>]" required>
                            <option value="">-- Selecciona un instructor --</option>
                            <?php foreach ($opcionesInstructores as $inst): ?>
                                <option value="<?php echo htmlspecialchars($inst['id_usuario'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($inst['id_usuario'] . ' - ' . $inst['especialidad'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" name="campos[<?php echo $col; ?>]" pattern="I[0-9]{8}" maxlength="9" placeholder="Ej. I19090622" title="Debe iniciar con mayúscula I seguido de 8 números" required>
                    <?php endif; ?>

                <?php elseif ($col === 'id_usuario_estudiante'): ?>
                    <?php if (!empty($opcionesEstudiantes)): ?>
                        <select name="campos[<?php echo $col; ?>]" required>
                            <option value="">-- Selecciona un estudiante --</option>
                            <?php foreach ($opcionesEstudiantes as $est): ?>
                                <option value="<?php echo htmlspecialchars($est['id_usuario'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($est['id_usuario'] . ' - ' . $est['carrera'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" name="campos[<?php echo $col; ?>]" pattern="E[0-9]{8}" maxlength="9" placeholder="Ej. E24090897" title="Debe iniciar con mayúscula E seguido de 8 números" required>
                    <?php endif; ?>

                <?php /*Usuario*/ ?>

                <?php elseif ($col === 'nombre_pila'): ?>
                    <input type="text" id="nombre_pila" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z .]+" maxlength="20" placeholder="Ej. Ma. Guadalupe" autocomplete="off" required>
                    <div id="reglas-nombre_pila" class="caja-reglas">
                        <p id="r-nom-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                        <p id="r-nom-len"> Entre 1 y 20 caracteres</p>
                    </div>

                <?php elseif ($col === 'apellido_pat'): ?>
                    <input type="text" id="apellido_pat" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z .]+" maxlength="15" placeholder="Ej. Jaimes" autocomplete="off" required>
                    <div id="reglas-apellido_pat" class="caja-reglas">
                        <p id="r-pat-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                        <p id="r-pat-len"> Entre 1 y 15 caracteres</p>
                    </div>

                <?php elseif ($col === 'apellido_mat'): ?>
                    <input type="text" id="apellido_mat" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z .]+" maxlength="15" placeholder="Ej. Escobar" autocomplete="off" required>
                    <div id="reglas-apellido_mat" class="caja-reglas">
                        <p id="r-mat-char"> Solo letras (sin acentos ni ñ), espacios y puntos</p>
                        <p id="r-mat-len"> Entre 1 y 15 caracteres</p>
                    </div>

                <?php elseif ($col === 'correo_elec'): ?>
                    <input type="text" id="correo_elec" name="campos[<?php echo $col; ?>]" pattern="[A-Z][a-z0-9]*@[a-z0-9.-]+\.[a-z]+" maxlength="25" placeholder="Ej. Diego12@gmail.com" autocomplete="off" required>
                    <div id="reglas-correo_elec" class="caja-reglas">
                        <p id="r-cor-ini"> Inicia con una letra mayuscula</p>
                        <p id="r-cor-fmt"> Formato válido con @ y dominio (ej. @gmail.com)</p>
                        <p id="r-cor-len"> Máximo 25 caracteres</p>
                    </div>

                <?php elseif ($col === 'contrasena'): ?>
                    <input type="password" id="contrasena" name="campos[<?php echo $col; ?>]" pattern="[A-Z][a-z0-9]{5}" minlength="6" maxlength="6" placeholder="Ej. Dego12" autocomplete="off" required>
                    <button type="button" id="ver" class="btn-ver" onclick="cambiar()">ver</button>
                    <div id="reglas-contrasena" class="caja-reglas">
                        <p id="r-pas-len"> Exactamente 6 caracteres</p>
                        <p id="r-pas-ini"> Inicia con una letra mayuscula</p>
                        <p id="r-pas-min"> Contiene al menos una letra minuscula más</p>
                        <p id="r-pas-num"> Contiene al menos un número (0-9)</p>
                        <p id="r-pas-alfa"> Solo minúsculas y números después de la primera letra</p>
                    </div>

                <?php /*estudiante*/?>

                <?php elseif ($col === 'carrera'): ?>
                    <select name="campos[<?php echo $col; ?>]" required>
                        <option value="">-- Selecciona una carrera --</option>
                        <option value="Sistemas computacionales">Sistemas computacionales</option>
                        <option value="Bioquimica">Bioquimica</option>
                        <option value="Quimica">Quimica</option>
                        <option value="Civil">Civil</option>
                        <option value="Electromecanica">Electromecanica</option>
                        <option value="Industrial">Industrial</option>
                        <option value="Turismo">Turismo</option>
                        <option value="Gestion empresarial">Gestion empresarial</option>
                    </select>

                <?php elseif ($col === 'semestre'): ?>
                    <input type="number" id="semestre" name="campos[<?php echo $col; ?>]" min="0" max="12" placeholder="0 - 12" required>
                    <div id="reglas-semestre" class="caja-reglas">
                        <p id="r-sem-rango"> Ingrese el semestre que está cursando (número entero del 0 al 12)</p>
                    </div>
                
                <?php /*instructor */ ?>

                <?php elseif ($col === 'especialidad'): ?>
                    <input type="text" id="especialidad" name="campos[<?php echo $col; ?>]" pattern="[A-Z][a-z ]*" maxlength="40" placeholder="Ej. Base de datos" autocomplete="off" required>
                    <div id="reglas-especialidad" class="caja-reglas">
                        <p id="r-esp-ini"> Inicia con una letra mayúscula</p>
                        <p id="r-esp-char"> Solo letras minúsculas y espacios después (sin acentos ni ñ)</p>
                        <p id="r-esp-len"> Entre 1 y 40 caracteres</p>
                    </div>

                <?php elseif ($col === 'sueldo'): ?>
                    <input type="number" id="sueldo" name="campos[<?php echo $col; ?>]" min="9000" max="35000" placeholder="9000 - 35000">
                    <div id="reglas-sueldo" class="caja-reglas">
                        <p id="r-sue-rango"> (opcional) por defecto 12000, número entero entre 9000 y 35000</p>
                    </div>

                <?php /*inscripcion */ ?>

                <?php elseif ($col === 'fecha'): ?>
                    <input type="date" name="campos[<?php echo $col; ?>]" required>
                
                <?php elseif ($col === 'estado_actual'): ?>
                    <input type="number" id="estado_actual" name="campos[<?php echo $col; ?>]" min="0" max="100" placeholder="0-100" autocomplete="off" required>
                    <div id="reglas-estado_actual" class="caja-reglas">
                        <p id="r-est-rango"> Número entero entre 0 y 100 (avance del estudiante)</p>
                    </div>

                <?php elseif ($col === 'nota_calificacion'): ?>
                    <input type="number" id="nota_calificacion" name="campos[<?php echo $col; ?>]" min="0" max="100" placeholder="0 - 100" autocomplete="off" required>
                    <div id="reglas-nota_calificacion" class="caja-reglas">
                        <p id="r-not-rango"> Número entero entre 0 y 100 (70-100 aprobatoria, 0-69 reprobatoria)</p>
                    </div>
                
                <?php /*categoria */ ?>

                <?php elseif ($col === 'id_cat'): ?>
                    <?php if ($tablaSeleccionada === 'curso' && !empty($opcionesCategorias)): ?>
                        <select name="campos[<?php echo $col; ?>]" required>
                            <option value="">-- Selecciona una categoría --</option>
                            <?php foreach ($opcionesCategorias as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['id_cat'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($cat['id_cat'] . ' - ' . $cat['nombrecat'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" id="id_cat" name="campos[<?php echo $col; ?>]" pattern="CAT[0-9]{2}" maxlength="5" placeholder="Ej. CAT01" autocomplete="off" required>
                        <div id="reglas-id_cat" class="caja-reglas">
                            <p id="r-cat-ini"> Inicia con CAT en mayuscula</p>
                            <p id="r-cat-num"> Seguido de exactamente 2 digitos (ej. CAT01)</p>
                        </div>
                    <?php endif; ?>
                
                <?php elseif($col === 'nombrecat'): ?>
                    <input type="text" id="nombrecat" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z ]+" maxlength="50" placeholder="Ej. Programacion web" autocomplete="off" required>
                    <div id="reglas-nombrecat" class="caja-reglas">
                        <p id="r-ncat-char"> Solo letras (sin acentos ni ñ) y espacios</p>
                        <p id="r-ncat-len"> Entre 1 y 50 caracteres</p>
                    </div>

                <?php elseif ($col === 'descripcion'): ?>
                    <input type="text" id="descripcion" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z0-9 ]+" maxlength="100" placeholder="Ej. Cursos de desarrollo web y bases de datos" autocomplete="off" required>
                    <div id="reglas-descripcion" class="caja-reglas">
                        <p id="r-desc-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                        <p id="r-desc-len"> Entre 1 y 100 caracteres</p>
                    </div>
                
                <?php /*curso */ ?>

                <?php elseif ($col === 'id_curso'): ?>
                    <?php if (in_array($tablaSeleccionada, ['leccion', 'inscripcion'])): ?>
                        <?php if(!empty($opcionesCursos)): ?>
                            <select name="campos[<?php echo $col; ?>]" id="select_id_curso" required>
                                <option value="">-- Selecciona un curso --</option>
                                <?php foreach ($opcionesCursos as $cur): ?>
                                    <option value="<?php echo htmlspecialchars($cur['id_curso'], ENT_QUOTES, 'UTF-8'); ?>" data-ordenes="<?php echo htmlspecialchars(implode(', ', $ordenesPorCurso[$cur['id_curso']] ?? []), ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($cur['id_curso'] . ' - ' . $cur['titulocur'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: 
                            $sinOpciones = true; ?>
                            <p>No se pueden ingresar registros en <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>
                            no hay cursos disponibles en la tabla <strong>curso</strong>. Registra primero uno en la tabla <strong>curso</strong>
                            </p>
                        <?php endif; ?>

                    <?php else: ?>
                        <input type="text" id="id_curso" name="campos[<?php echo $col; ?>]" pattern="C[0-9]{1,2}" maxlength="3" placeholder="Ej. C01" autocomplete="off" required>
                        <div id="reglas-id_curso" class="caja-reglas">
                            <p id="r-cur-ini"> Inicia con C en mayúscula</p>
                            <p id="r-cur-num"> Seguido de 1 o 2 dígitos (C01, C99 o tambien C1)</p>
                        </div>
                    <?php endif; ?>
                
                <?php elseif ($col === 'titulocur'): ?>
                    <input type="text" id="titulocur" name="campos[<?php echo $col; ?>]" pattern="[A-Za-z ]+" maxlength="60" placeholder="Ej. Fundamentos de Programacion" autocomplete="off" required>
                    <div id="reglas-titulocur" class="caja-reglas">
                        <p id="r-tcur-char"> Solo letras (sin acentos ni ñ) y espacios</p>
                        <p id="r-tcur-len"> Entre 1 y 60 caracteres</p>
                    </div>
                
                <?php elseif ($col === 'costo'): ?>
                    <input type="number" id="costo" name="campos[<?php echo $col; ?>]" min="1500" max="4200" placeholder="1500 - 4200" autocomplete="off" required>
                    <div id="reglas-costo" class="caja-reglas">
                        <p id="r-cos-rango"> Número entero entre 1500 y 4200</p>
                    </div>

                <?php elseif ($col === 'duracion'): ?>
                    <select name="campos[<?php echo $col; ?>]" required>
                        <option value="">-- Selecciona duración (horas) --</option>
                        <option value="30">30</option>
                        <option value="40">40</option>
                        <option value="60">60</option>
                        <option value="75">75</option>
                        <option value="90">90</option>
                        <option value="120">120</option>
                    </select>
                
                <?php /*leccion */?>

                <?php elseif ($col === 'id_leccion'): ?>
                    <input type="text" id="id_leccion" name="campos[<?php echo $col; ?>]" pattern="LEC[1-9][0-9]?" maxlength="5" placeholder="Ej. LEC1" autocomplete="off" required>
                    <div id="reglas-id_leccion" class="caja-reglas">
                        <p id="r-lec-ini"> Inicia con LEC en mayúsculas</p>
                        <p id="r-lec-num"> Seguido de un número del 1 al 99 sin cero a la izquierda (ej. LEC1, LEC23)</p>
                    </div>

                <?php elseif ($col === 'titulolecci'): ?>
                    <input type="text" id="titulolecci" name="campos[<?php echo $col; ?>]" maxlength="60" pattern="[A-Za-z0-9 ]+" placeholder="Ej. Python para todos edicion 9" autocomplete="off" required>
                    <div id="reglas-titulolecci" class="caja-reglas">
                        <p id="r-tlec-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                        <p id="r-tlec-len"> Entre 1 y 60 caracteres</p>
                    </div>

                <?php elseif ($col === 'contenido'): ?>
                    <input type="text" id="contenido" name="campos[<?php echo $col; ?>]" maxlength="80" pattern="[A-Za-z0-9 ]+" placeholder="Ej. 50 paginas de estudio en HTML" autocomplete="off" required>
                    <div id="reglas-contenido" class="caja-reglas">
                        <p id="r-cont-char"> Solo letras (sin acentos ni ñ), números y espacios</p>
                        <p id="r-cont-len"> Entre 1 y 80 caracteres</p>
                    </div>

                <?php elseif ($col === 'numorden'): ?>
                    <input type="number" id="numorden" name="campos[<?php echo $col; ?>]" min="1" max="99" placeholder="1 - 99" autocomplete="off" required>
                    <div id="reglas-numorden" class="caja-reglas">
                        <p id="r-ord-rango"> Número entero entre 1 y 99</p>
                        <p id="r-ord-unico"> No esta repetido en el curso seleccionado </p>
                    </div>
                    
                    <?php if ($tablaSeleccionada === 'leccion'): ?>
                        <br><small id="info_numorden">Selecciona un curso para ver sus números de orden ocupados.</small>
                    <?php endif; ?>

                
                <?php else: ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" required>
                <?php endif; ?>
            </div>
            <br>
        <?php endforeach; ?>

        <button type="submit" name="insertar" <?php echo $sinOpciones ? 'disabled' : ''; ?>>Guardar registro</button>
    </form>
<?php else: ?>
    <p>No se pudo cargar la estructura de esta tabla.</p>
<?php endif; ?>