<?php
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $usuario = trim($_POST['usuario']??'');
    $contra = trim($_POST['contra']??'');

    $server="pgsql:host=127.0.0.1;port=5432;dbname=PlataformaOnline_DiegoJaimes";

    try{
        $test=new PDO($server, $usuario, $contra, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        $_SESSION['usuario'] = $usuario;
        $_SESSION['contra'] = $contra;

        header('Location: ../../index.php');
        exit;
    }catch(PDOException $e){
        header('Location: ../../formularios/autorizacion/login.html?error=1');
        exit;
    }
}else{
    header('Location: ../../formularios/autorizacion/login.html');
    exit;
}