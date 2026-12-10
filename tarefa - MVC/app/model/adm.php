<?php

require_once __DIR__ . '/../config/database.php';

class adm {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function buscarSenha($senhaadm) {
        $sql = "SELECT * FROM loguin WHERE senha_adm = ?" ;
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $senhaadm);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

}

?>