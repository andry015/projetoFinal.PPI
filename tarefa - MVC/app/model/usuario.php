<?php

require_once __DIR__ . '/../config/database.php';

class Usuario {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function buscarPorTurma($turma) {

        $sql = "SELECT * FROM turmas WHERE turma = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $turma);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }

    public function listarTurmas() {

        $sql = "SELECT id, turma FROM turmas";

        $resultado = $this->conn->query($sql);

        $turmas = [];

        while ($row = $resultado->fetch_assoc()) {
            $turmas[] = $row;
        }

        return $turmas;
    }

    public function listarMuralPorTurma($id_turma) {

        $sql = "SELECT id, tipo, descricao, data_criacao
                FROM mural
                WHERE id_turma = ?
                ORDER BY data_criacao DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_turma);
        $stmt->execute();

        $resultado = $stmt->get_result();

        $publicacoes = [];

        while ($row = $resultado->fetch_assoc()) {
            $publicacoes[] = $row;
        }

        return $publicacoes;
    }
}

?>