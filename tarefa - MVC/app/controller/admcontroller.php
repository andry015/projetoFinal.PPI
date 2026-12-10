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
        $erro = "Digite a senha do administrador!";
        include __DIR__ . "/../view/loginadm.php";
        exit;
    }

    if(!isset($_SESSION['id'])){
        header("Location: index.php");
        exit;
    }

    $adm = $this->admModel->buscarPorId($_SESSION['id']);

    if($adm && !empty($adm['senha_adm']) && password_verify($senhaadm, $adm['senha_adm'])){

        session_regenerate_id(true);
        $_SESSION['tipo'] = 'adm';

        header("Location: index.php?action=painelAdm");
        exit;

    } else {

        $erro = "Senha do administrador incorreta!";
        include __DIR__ . "/../view/loginadm.php";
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