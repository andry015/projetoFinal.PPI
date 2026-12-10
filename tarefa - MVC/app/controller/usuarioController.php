<?php

require_once __DIR__ . '/../model/usuario.php';

class UsuarioController {
    private $UsuarioModel;

    public function __construct() {
        $this->UsuarioModel = new Usuario();
    }
    #obs: estudar isso
    public function index() {
        if (isset($_SESSION['tipo'])) {
            if ($_SESSION['tipo'] === 'adm') {
                header("Location: index.php?action=painelAdm");
                exit;
            }

            if ($_SESSION['tipo'] === 'aluno') {
                header("Location: index.php?action=painelAluno");
                exit;
            }
        }

        $turmas = $this->UsuarioModel->listarTurmas();

        include __DIR__ . '/../view/login.php';
    }

    public function autenticar() {
        $adm_sim_nao = $_POST['adm'] ?? '';
        $turma = trim($_POST['turma'] ?? '');
        $senha = trim($_POST['senha'] ?? '');

        if (
            empty($turma) ||
            ($adm_sim_nao !== 'true' && $adm_sim_nao !== 'false') ||
            ($adm_sim_nao === 'false' && empty($senha))
        ) {
            $erro = "Preencha todos os campos!";
            $turmas = $this->UsuarioModel->listarTurmas();
            include __DIR__ . '/../view/login.php';
            exit;
        }

        $dadosTurma = $this->UsuarioModel->buscarPorTurma($turma);

        if (!$dadosTurma) {
            $erro = "Turma não encontrada!";
            $turmas = $this->UsuarioModel->listarTurmas();
            include __DIR__ . '/../view/login.php';
            exit;
        }

        // ENTRADA DO ADMINISTRADOR
        if ($adm_sim_nao === 'true') {
            session_regenerate_id(true);

            $_SESSION['id_adm'] = $dadosTurma['id_adm'];
            $_SESSION['id_turma'] = $dadosTurma['id'];
            $_SESSION['nome'] = $dadosTurma['nome'];

            header("Location: index.php?action=loginadm");
            exit;
        }

        // ENTRADA DO ALUNO
        if (password_verify($senha, $dadosTurma['senha'])) {
            session_regenerate_id(true);

            $_SESSION['id_turma'] = $dadosTurma['id'];
            $_SESSION['id'] = $dadosTurma['id'];
            $_SESSION['nome'] = $dadosTurma['nome'];
            $_SESSION['tipo'] = 'aluno';

            header("Location: index.php?action=painelAluno");
            exit;
        }

        $erro = "Turma ou senha incorretas!";
        $turmas = $this->UsuarioModel->listarTurmas();
        include __DIR__ . '/../view/login.php';
        exit;
    }

    public function painelAluno() {
        if (
            !isset($_SESSION['id_turma']) ||
            ($_SESSION['tipo'] ?? '') !== 'aluno'
        ) {
            header("Location: index.php");
            exit;
        }

        $turmas = $this->UsuarioModel->listarTurmas();
        include __DIR__ . '/../view/painelAluno.php';
    }

    public function loginadm() {
        if (!isset($_SESSION['id_adm'])) {
            header("Location: index.php");
            exit;
        }

        include __DIR__ . '/../view/loginadm.php';
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();

        header("Location: index.php");
        exit;
    }
}
?>