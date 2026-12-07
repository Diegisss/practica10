<?php
/** @var PDO $con */

if (isset($_POST['btn_recuperar'])) {
    $codbit = $_POST['codbit'] ?? '';

    if (!empty($codbit) && is_numeric($codbit)) {
        try {
            $stm = $con->prepare("CALL recuperar(?)");
            $stm->execute([(int)$codbit]);
            echo "<p>Registro $codbit recuperado con éxito.</p>";
        } catch (PDOException $e) {
            echo "<p>No se pudo recuperar el registro (posible restricción de llave foránea o dato duplicado): " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        }
    } else {
        echo "<p>Seleccione un registro válido de la bitácora.</p>";
    }
}

$filas = [];
try {
    $stmt = $con->query("SELECT * FROM consultar_bitacora() ORDER BY codbit DESC");
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Error al cargar la bitácora.</p>";
}
?>