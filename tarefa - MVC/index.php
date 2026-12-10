<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once __DIR__ . '/app/controller/alunocontroller.php';
    require_once __DIR__ . '/app/controller/usuariocontroller.php';

    $controller = new alunoController();
    $usuarioController = new UsuarioController();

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

        default:
            $usuarioController->index();
            break;
    }
?>