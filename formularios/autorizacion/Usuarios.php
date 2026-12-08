<?php
$db = 'PlataformaOnline_DiegoJaimes';
$host = 'localhost';
$usuario = 'a24090897';
$contra = 'a24090897.BD.';
$rolesDe = ['usuario1' => 'sin permisos asignados', 'usuario2' => 'sin permisos asignados'];

try{
    $con = new PDO("pgsql:host=$host;dbname=$db", $usuario, $contra);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stm = $con->prepare("SELECT DISTINCT privilege_type FROM information_schema.role_table_grants WHERE grantee = ? AND table_schema = 'public' AND table_name <> 'bitacora' AND privilege_type IN ('SELECT', 'INSERT', 'UPDATE', 'DELETE')");
    foreach(['usuario1', 'usuario2'] as $usuario){
        $stm->execute([$usuario]);
        $permisos = $stm->fetchAll(PDO::FETCH_COLUMN);

        $nombresComunes = [];
        foreach($permisos as $permiso){
            if($permiso === 'SELECT'){
                $nombresComunes[] = 'Consulta';
            }elseif($permiso === 'INSERT'){
                $nombresComunes[] = 'Insercion';
            }elseif($permiso === 'DELETE'){
                $nombresComunes[] = 'Eliminacion';
            }elseif($permiso === 'UPDATE'){
                $nombresComunes[] = 'Actualizacion';
            }
        }
        if(!empty($nombresComunes)){
            $rolesDe[$usuario] = implode(', ', $nombresComunes);
        }
    }
}catch(PDOException $e){
    $rolesDe['usuario1'] = 'error de accesos';
    $rolesDe['usuario2'] = 'error de accesos';
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="../../css/login.css">
</head>
<body style="background-color: azure;">
    <h3>Credenciales del Sistema</h3>
    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Contraseña</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>a24090897</code></td>
                <td><code>Administrador</code></td>
                <td><code>a24090897.BD.</code></td>
            </tr>
            <tr>
                <td><code>usuario1</code></td>
                <td><code><?php echo htmlspecialchars($rolesDe['usuario1'], ENT_QUOTES, 'UTF-8'); ?></code></td>
                <td><code>usuario1.BD.</code></td>
            </tr>
            <tr>
                <td><code>usuario2</code></td>
                <td><code><?php echo htmlspecialchars($rolesDe['usuario2'], ENT_QUOTES, 'UTF-8'); ?></code></td>
                <td><code>usuario2.BD.</code></td>
            </tr>
        </tbody>
    </table>
</body>
</html>