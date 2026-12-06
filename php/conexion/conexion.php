<?php
session_start();

class Connection{
    private $server ="pgsql:host=127.0.0.1;port=5432;dbname=PlataformaOnline_DiegoJaimes";
    private $user, $password;
    private $option = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC);
    protected $con;


    public function openConnection(){
        /*En caso de que no haya una sesion*/
        if(!isset($_SESSION['usuario'])){
            header('Location: ../../formularios/autorizacion/login.html');
            exit;
        }

        $this->user=$_SESSION['usuario'];
        $this->password=$_SESSION['contra'];

        try{
            $this->con = new PDO($this->server, $this->user, $this->password, $this->option);
            return $this->con;
        }catch(PDOException $e){
            echo "Problema en la conexión: " . $e->getMessage();
            exit;
        }
    }
}