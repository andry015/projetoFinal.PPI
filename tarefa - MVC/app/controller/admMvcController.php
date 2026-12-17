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
        $data_evento = $this->formatarData($_POST['data_evento'] ?? '');

        $categorias = ['atividade', 'trabalho', 'prova', 'projeto'];

        if (in_array($tipo, $categorias) && $descricao !== '' && $data_evento !== null) {
        $this->admMvcModel->criar($tipo, $descricao, $data_evento, $_SESSION['id_turma']);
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
        $data_evento = $this->formatarData($_POST['data_evento'] ?? '');

        if ($id > 0 && $descricao !== '' && $data_evento !== null) {
        $this->admMvcModel->editar($descricao, $data_evento, $id, $_SESSION['id_turma']);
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

    // Converte a data do formulário para o formato do MySQL
    private function formatarData($valor) {
    $data = DateTime::createFromFormat('Y-m-d\TH:i', $valor);
    return $data ? $data->format('Y-m-d H:i:s') : null;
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
