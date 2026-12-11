<?php
/** @var PDO $con */

if (isset($_POST['btn_recuperar'])) {
    $codbit = $_POST['codbit'] ?? '';

    if (!empty($codbit) && is_numeric($codbit)) {
        try {
            $stm = $con->prepare("CALL recuperar(?)");
            $stm->execute([(int)$codbit]);
            echo "<p class='alerta-exito'>Registro $codbit recuperado con éxito.</p>";
        } catch (PDOException $e) {
            $codigo = $e->getCode();

            if ($codigo === '23503') {
                echo "<p class='alerta-error'><strong>No se pudo recuperar:</strong> El registro está relacionado con datos en otra tabla (llave foránea). Por ejemplo, un curso con lecciones o un padre con registros hijos.</p>";
            } elseif ($codigo === '23505') {
                echo "<p class='alerta-error'><strong>No se pudo recuperar:</strong> Ese registro ya existe actualmente en la tabla (llave duplicada).</p>";
            } elseif ($codigo === 'P0001') {
                echo "<p class='alerta-aviso'><strong>Aviso:</strong> No existe ese registro en la bitácora o esa operación no se puede recuperar.</p>";
            } else {
                echo "<p class='alerta-error'><strong>Error al recuperar:</strong> No se pudo completar la operación.</p>";
            }
        }
    } else {
        echo "<p class='alerta-aviso'>Seleccione un registro válido de la bitácora.</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM consultar_bitacora() ORDER BY codbit DESC");
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p class='alerta-error'>Error al cargar la bitácora.</p>";
}
?>