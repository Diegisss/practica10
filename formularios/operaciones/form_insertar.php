<?php
/** @var string $tablaSeleccionada */
/** @var array $columnas */
?>

<h2>Insertar nuevo registro en la tabla: <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if ($tablaSeleccionada === 'leccion'): ?>
    <p><strong>Nota:</strong> El <strong>id_leccion</strong> es unico (<code>LEC1</code> a <code>LEC99</code>, sin cero a la izquierda) y no se repite entre cursos, ademas el número de lección dentro de cada curso se controla con <strong>numorden</strong> (único por curso), en título y contenido usa solo letras, números y espacios (sin acentos ni signos).</p>
<?php endif; ?>
<br>

<?php if (!empty($leccionesUsadas)): ?>
    <p><strong>IDs de lección ya usados:</strong> <?php echo htmlspecialchars(implode(', ', $leccionesUsadas), ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<br>

<?php if (!empty($columnas)): ?>
    <form action="index.php" method="post">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="INSERT">
        <input type="hidden" name="accion" value="ejecutar">

        <?php foreach ($columnas as $col): ?>
            <div>
                <label><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>:</label><br>

                <?php if ($col === 'id_usuario'): ?>
                    <?php if (in_array($tablaSeleccionada, ['estudiante', 'instructor', 'administrador']) && !empty($opcionesUsuarios)): ?>
                        <select name="campos[<?php echo $col; ?>]" required>
                            <option value="">-- Selecciona un usuario --</option>
                            <?php foreach ($opcionesUsuarios as $u): ?>
                                <option value="<?php echo htmlspecialchars($u['id_usuario'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($u['id_usuario'] . ' - ' . $u['nombre_pila'] . ' ' . $u['apellido_pat'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" name="campos[<?php echo $col; ?>]" pattern="[EIA][0-9]{8}" maxlength="9" placeholder="Ej. E24090897" title="Debe iniciar con mayúscula E, I o A seguido de 8 números" required>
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

                <?php elseif ($col === 'nombre_pila'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="20" required>

                <?php elseif (in_array($col, ['apellido_pat', 'apellido_mat'])): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="15" required>

                <?php elseif ($col === 'correo_elec'): ?>
                    <input type="email" name="campos[<?php echo $col; ?>]" maxlength="25" placeholder="usuario@gmail.com" required>

                <?php elseif ($col === 'contrasena'): ?>
                    <input type="password" id = "contrasena" name="campos[<?php echo $col; ?>]" maxlength="6" placeholder="Máx. 6 caracteres" required>
                    <button type="button" id="ver" class="btn-ver" onclick="cambiar()">ver</button>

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
                    <input type="number" name="campos[<?php echo $col; ?>]" min="0" max="12" placeholder="0 - 12" required>

                <?php elseif ($col === 'sueldo'): ?>
                    <input type="number" name="campos[<?php echo $col; ?>]" min="9000" max="35000" placeholder="9000 - 35000 (opcional)">

                <?php elseif ($col === 'costo'): ?>
                    <input type="number" name="campos[<?php echo $col; ?>]" min="1500" max="4200" placeholder="1500 - 4200" required>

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

                <?php elseif ($col === 'numorden'): ?>
                    <input type="number" name="campos[<?php echo $col; ?>]" min="1" max="99" placeholder="1 - 99" required>
                    
                    <?php if ($tablaSeleccionada === 'leccion'): ?>
                        <br><small id="info_numorden">Selecciona un curso para ver sus números de orden ocupados.</small>
                    <?php endif; ?>

                <?php elseif ($col === 'fecha'): ?>
                    <input type="date" name="campos[<?php echo $col; ?>]" required>

                <?php elseif (in_array($col, ['estado_actual', 'nota_calificacion'])): ?>
                    <input type="number" name="campos[<?php echo $col; ?>]" min="0" max="100" placeholder="0 - 100" required>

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
                        <input type="text" name="campos[<?php echo $col; ?>]" pattern="CAT[0-9]{2}" maxlength="5" placeholder="Ej. CAT01" title="Debe iniciar con CAT en mayúsculas seguido de 2 números" required>
                    <?php endif; ?>

                <?php elseif ($col === 'id_curso'): ?>
                    <?php if (in_array($tablaSeleccionada, ['leccion', 'inscripcion']) && !empty($opcionesCursos)): ?>
                        <select name="campos[<?php echo $col; ?>]" id="select_id_curso" required>
                            <option value="">-- Selecciona un curso --</option>
                            <?php foreach ($opcionesCursos as $cur): ?>
                                <option value="<?php echo htmlspecialchars($cur['id_curso'], ENT_QUOTES, 'UTF-8'); ?>" data-ordenes="<?php echo htmlspecialchars(implode(', ', $ordenesPorCurso[$cur['id_curso']] ?? []), ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($cur['id_curso'] . ' - ' . $cur['titulocur'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" name="campos[<?php echo $col; ?>]" pattern="C[0-9]{1,2}" maxlength="3" placeholder="Ej. C01" title="Debe iniciar con C mayúscula seguido de 1 o 2 números" required>
                    <?php endif; ?>

                <?php elseif ($col === 'id_leccion'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" pattern="LEC[1-9][0-9]?" maxlength="5" placeholder="Ej. LEC1" title="Debe iniciar con LEC seguido de un número del 1 al 99 (sin cero a la izquierda)" required>

                <?php elseif ($col === 'titulolecci'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="60" pattern="[A-Za-z0-9 ]+" placeholder="Solo letras, números y espacios (sin acentos)" title="Solo letras sin acentos, números y espacios un max de 60" required>

                <?php elseif ($col === 'contenido'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="80" pattern="[A-Za-z0-9 ]+" placeholder="Solo letras, números y espacios (sin acentos)" title="Solo letras sin acentos, números y espacios, un max de 80" required>
                
                <?php else: ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" required>
                <?php endif; ?>
            </div>
            <br>
        <?php endforeach; ?>

        <button type="submit" name="insertar">Guardar registro</button>
    </form>
<?php else: ?>
    <p>No se pudo cargar la estructura de esta tabla.</p>
<?php endif; ?>