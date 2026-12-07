<?php
/** @var string $tablaSeleccionada */
/** @var array $columnas */
?>

<h2>Insertar nuevo registro en la tabla: <?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($columnas)): ?>
    <form action="index.php" method="post">
        <input type="hidden" name="tabla" value="<?php echo htmlspecialchars($tablaSeleccionada, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" name="op" value="INSERT">
        <input type="hidden" name="accion" value="ejecutar">

        <?php foreach ($columnas as $col): ?>
            <div>
                <label><?php echo htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>:</label><br>

                <?php if (in_array($col, ['id_usuario', 'id_usuario_estudiante', 'id_usuario_instructor'])): ?>
                    <input type="text" 
                           name="campos[<?php echo $col; ?>]" 
                           pattern="[EIAeia][0-9]{8}" 
                           maxlength="9" 
                           placeholder="Ej. E24090897" 
                           title="Debe iniciar con E, I o A seguido de 8 números" 
                           required>

                <?php elseif ($col === 'nombre_pila'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="20" required>

                <?php elseif (in_array($col, ['apellido_pat', 'apellido_mat'])): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="15" required>

                <?php elseif ($col === 'correo_elec'): ?>
                    <input type="email" name="campos[<?php echo $col; ?>]" maxlength="25" placeholder="usuario@gmail.com" required>

                <?php elseif ($col === 'contrasena'): ?>
                    <input type="password" name="campos[<?php echo $col; ?>]" maxlength="6" placeholder="Máx. 6 caracteres" required>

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

                <?php elseif ($col === 'fecha'): ?>
                    <input type="date" name="campos[<?php echo $col; ?>]" required>

                <?php elseif (in_array($col, ['estado_actual', 'nota_calificacion'])): ?>
                    <input type="number" name="campos[<?php echo $col; ?>]" min="0" max="100" placeholder="0 - 100" required>

                <?php elseif ($col === 'id_cat'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="5" placeholder="Ej. CAT01" required>

                <?php elseif ($col === 'id_curso'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="3" placeholder="Ej. C01" required>

                <?php elseif ($col === 'id_leccion'): ?>
                    <input type="text" name="campos[<?php echo $col; ?>]" maxlength="5" placeholder="Ej. LEC1" required>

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