<?php

require_once __DIR__ . '/../model/usuario.php';

class UsuarioController{
    private $UsuarioModel;

    public function __construct(){
        $this->UsuarioModel = new Usuario();
    }

    public function index(){
        if(isset($_SESSION['id'])){
            header("location: index.php?action=painelAluno");
            exit;
        }

        $turmas = $this->UsuarioModel->listarTurmas();

        include __DIR__ . "/../view/login.php";
    }

    public function autenticar(){
        

        
        $adm_sim_nao = trim($_POST['adm'] ?? '');

        #quando for true

        if($adm_sim_nao == 'true'){

            $turma = trim($_POST['turma'] ?? '');
            $senha = trim($_POST['senha'] ?? '');

            if(empty($turma) || empty($senha)){
            $erro = "preencha sua turma ou senha";
            $turmas = $this->UsuarioModel->listarTurmas();
            include __DIR__ . "/../view/login.php";
            exit;
        }
        
        $usuario = $this->UsuarioModel->buscarPorTurma($turma);
        

        if($usuario && password_verify($senha, $usuario['senha'])){

            session_regenerate_id(true);
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: index.php?action=loginadm");
            exit;

        }

        }

        #e quando for false

        if($adm_sim_nao == 'false'){

            $turma = trim($_POST['turma'] ?? '');
            $senha = trim($_POST['senha'] ?? '');

            if(empty($turma) || empty($senha)){
            $erro = "preencha sua turma ou senha";
            $turmas = $this->UsuarioModel->listarTurmas();
            include __DIR__ . "/../view/login.php";
            exit;
        }
        
        $usuario = $this->UsuarioModel->buscarPorTurma($turma);
        

        if($usuario && password_verify($senha, $usuario['senha'])){

            session_regenerate_id(true);
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: index.php?action=painelAluno");
            exit;

        }else{
            $erro = "senha invalida!";
            include __DIR__ . '/../view/login.php';
            exit;
        }

        }

        $erro = "preencha todos os campus";
        $turmas = $this->UsuarioModel->listarTurmas();
        include __DIR__ . '/../view/login.php';
    }

    public function painelAluno(){
        if(!isset($_SESSION['id'])){
            header("Location: index.php");
            exit;
        }
        $turmas = $this->UsuarioModel->listarTurmas();
        include __DIR__ . '/../view/painelAluno.php';
    }

    public function loginadm(){
        if(!isset($_SESSION['id'])){
            header("Location: index.php");
            exit;
        }
        $turmas = $this->UsuarioModel->listarTurmas();
        include __DIR__ . '/../view/loginadm.php';
    }

    public function logout(){
        session_destroy();
        
        header("Location: index.php");
        exit;
    }
}


?>