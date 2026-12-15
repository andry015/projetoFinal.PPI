<?php

require_once __DIR__ . '/../model/admMvc.php';

class admMvcController {

    private $admMvcModel;

    public function __construct() {
        $this->admMvcModel = new admMvc();
    }

    // Abrir painel do administrador
    public function index() {

        if (!isset($_SESSION['id_adm']) || !isset($_SESSION['id_turma']) || ($_SESSION['tipo'] ?? '') !== 'adm') {
            header("Location: index.php");
            exit;
        }

        $id_turma = $_SESSION['id_turma'];

        $categorias = [
            'atividade' => 'Atividades',
            'trabalho'  => 'Trabalhos',
            'prova'     => 'Provas',
            'projeto'   => 'Projetos'
        ];

        $publicacoes = $this->admMvcModel->listar($id_turma);

        $porCategoria = array_fill_keys(array_keys($categorias), []);

        foreach ($publicacoes as $publicacao) {

            $tipo = $publicacao['tipo'];

            if (isset($porCategoria[$tipo])) {
                $porCategoria[$tipo][] = $publicacao;
            }
        }

        include __DIR__ . '/../view/painelAdm.php';
    }

    // Criar publicação
    public function criar(){

        if (!$this->verificarAcesso()) {
            return;
        }

        $tipo = $_POST['tipo'] ?? '';
        $descricao = trim($_POST['descricao'] ?? '');

        $categorias = ['atividade', 'trabalho', 'prova', 'projeto'];

        if (in_array($tipo, $categorias) && $descricao !== '') {

            $this->admMvcModel->criar($tipo,$descricao,$_SESSION['id_turma']);
        }

        header("Location: index.php?action=painelAdm");
        exit;
    }

    // Editar publicação
    public function editar() {

        if (!$this->verificarAcesso()) {
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $descricao = trim($_POST['descricao'] ?? '');

        if ($id > 0 && $descricao !== '') {

            $this->admMvcModel->editar($descricao,$id,$_SESSION['id_turma']);
        }

        header("Location: index.php?action=painelAdm");
        exit;
    }

    // Excluir publicação
    public function excluir() {

        if (!$this->verificarAcesso()) {
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {

            $this->admMvcModel->excluir($id,$_SESSION['id_turma']);
        }

        header("Location: index.php?action=painelAdm");
        exit;
    }

    // Verificar se é administrador
    private function verificarAcesso() {

        if (!isset($_SESSION['id_adm']) || !isset($_SESSION['id_turma']) || ($_SESSION['tipo'] ?? '') !== 'adm') {
            header("Location: index.php");
            exit;
        }

        return true;
    }
}

?>
