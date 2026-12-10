<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once __DIR__ . '/app/controller/admMvcController.php';
    require_once __DIR__ . '/app/controller/usuarioController.php';
    require_once __DIR__ . '/app/controller/admController.php';

    $controller = new admMvcController();
    $usuarioController = new UsuarioController();
    $admcontroller = new admController();

    $action = $_GET['action'] ?? 'index';

    switch ($action) {

        case 'criar':
            $controller->criar();
            break;

        case 'excluir':
            $controller->excluir();
            break;

        case 'editar':
            $controller->editar();
            break;

        case 'tarefas':
            $controller->index();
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

        case 'painelAdm':
            $admcontroller->painelAdm();
            break;

        default:
            $usuarioController->index();
            break;
    }
?>