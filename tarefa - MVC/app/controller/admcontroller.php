<?php

require_once __DIR__ . '/../model/adm.php';

class admController {

    private $admModel;

    public function __construct() {
        $this->admModel = new adm();
    }

    public function verificarSenha(){
        $senhaadm = trim($_POST['senhaadm'] ?? '');

        if(empty($senhaadm)){
            $erro = "preencha sua turma ou senha";
            include __DIR__ . "/../view/loginadm.php";
            exit;
        }

        $adm = $this->admModel->buscarSenha($senhaadm);
        
        
        if($adm && password_verify($senhaadm, $adm['senha_adm'])){
                
            session_regenerate_id(true);
            $_SESSION['id'] = $adm['id'];
            $_SESSION['nome'] = $adm['nome'];

            header("Location: index.php?action=painelAdm");
            exit;

        }
    }


    public function painelAdm(){
        if(!isset($_SESSION['id'])){
            header("Location: index.php");
            exit;
        }

        include __DIR__ . '/../view/painelAdm.php';
    }
}
?>