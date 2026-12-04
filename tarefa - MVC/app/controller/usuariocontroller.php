<?php 

require_once __DIR__ . '/../model/usuario.php';

class UsuarioController{
    private $UsuarioModel; 

    public function __construct(){
        $this->UsuarioModel = new Usuario();
    }

    public function index(){
        if(isset($_SESSION['id'])){
            header("location: index.php?action=painel");
            exit;
        }

        include __DIR__ . "/../view/login.php";
    }

    public function autenticar(){
        if(!isset($_POST['senha'])){
            header("Location: index.php");
            exit;
        }

        
        $senha = $_POST['senha'];

        if(empty($senha)){
            $erro = "preencha sua senha";
            include __DIR__ . "/../view/login.php";
            exit;
        }
        
        $usuario = $this->UsuarioModel->buscarPorEmail($senha);

        if($usuario && password_verify($senha, $usuario['senha'])){

            session_regenerate_id(true);
            $_SESSION['id'] = $usuario['id'];

            header("Location: index.php?action=painel");
            exit;

        }

        $erro = "E-mail ou senha estão incorretos";
        include __DIR__ . '/../view/login.php';
    }

    public function painel(){
        if(!isset($_SESSION['id'])){
            header("Location: index.php");
            exit;
        }
        include __DIR__ . '/../view/painel.php';
    }

    public function logout(){
        session_destroy();
        
        header("Location: index.php");
        exit;
    }
}


?>