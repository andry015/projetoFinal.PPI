<?php

require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function buscarPorEmail($turma) {
        $sql = "SELECT * FROM 'login' WHERE turma = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $turma);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
}

?>