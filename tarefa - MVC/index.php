<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/app/controller/admMvcController.php';
require_once __DIR__ . '/app/controller/usuarioController.php';
require_once __DIR__ . '/app/controller/admcontroller.php';

$admMvccontroller = new admMvcController();
$usuarioController = new UsuarioController();
$admcontroller = new admController();

$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'criar':
        $admMvccontroller->criar();
        break;

    case 'editar':
        $admMvccontroller->editar();
        break;

    case 'excluir':
        $admMvccontroller->excluir();
        break;

    case 'painelAdm':
        $admMvccontroller->index();
        break;

    case 'autenticar':
        $usuarioController->autenticar();
        break;

    case 'loginadm':
        $usuarioController->loginadm();
        break;

    case 'logout':
        $usuarioController->logout();
        break;

    case 'painelAluno':
        $usuarioController->painelAluno();
        break;

    case 'verificarSenha':
        $admcontroller->verificarSenha();
        break;

    default:
        $usuarioController->index();
        break;
}

?>
