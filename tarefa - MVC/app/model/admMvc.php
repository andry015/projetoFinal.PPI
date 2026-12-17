<?php

require_once __DIR__ . '/../config/database.php';

class admMvc {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    // Listar publicações da turma
    public function listar($id_turma) {

        $sql = "SELECT * FROM mural WHERE id_turma = ?
                ORDER BY data_evento IS NULL, data_evento ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_turma);
        $stmt->execute();

        $resultado = $stmt->get_result();

        $publicacoes = [];

        while ($row = $resultado->fetch_assoc()) {
            $publicacoes[] = $row;
        }

        $stmt->close();

        return $publicacoes;
    }

    // Criar publicação
    public function criar($tipo, $descricao, $data_evento, $id_turma) {

    $sql = "INSERT INTO mural (tipo, descricao, data_evento, id_turma)
            VALUES (?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sssi", $tipo, $descricao, $data_evento, $id_turma);

    $resultado = $stmt->execute();

    $stmt->close();

    return $resultado;
    }

    // Editar publicação
    public function editar($descricao, $data_evento, $id, $id_turma) {

    $sql = "UPDATE mural SET descricao = ?, data_evento = ?
            WHERE id = ? AND id_turma = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ssii", $descricao, $data_evento, $id, $id_turma);

    $resultado = $stmt->execute();
    
    $stmt->close();

    return $resultado;
    }

    // Excluir publicação
    public function excluir($id, $id_turma) {

        $sql = "DELETE FROM mural
                WHERE id = ? AND id_turma = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $id_turma);

        $resultado = $stmt->execute();

        $stmt->close();

        return $resultado;
    }
}

?>
