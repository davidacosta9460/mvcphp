<?php
// Escudo de seguridad: Si la clase ya fue cargada, no la vuelvas a declarar.
if (!class_exists('IPS')) {

    class IPS {
        private $conn; 
        public $idIPS, $codHabilitacionIPS, $nomIPS, $status;

        public function __construct($db) { 
            $this->conn = $db; 
        }

        public function read() {
            return $this->conn->query("SELECT * FROM ips ORDER BY idIPS DESC");
        }

        public function readOne() {
            $stmt = $this->conn->prepare("SELECT * FROM ips WHERE idIPS = ?");
            $stmt->execute([$this->idIPS]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
            $sql = "INSERT INTO ips SET codHabilitacionIPS=:codHabilitacionIPS, nomIPS=:nomIPS, status=1";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codHabilitacionIPS' => $this->codHabilitacionIPS,
                ':nomIPS' => $this->nomIPS
            ]);
        }

        public function update() {
            $sql = "UPDATE ips SET codHabilitacionIPS=:codHabilitacionIPS, nomIPS=:nomIPS WHERE idIPS=:idIPS"; // NUEVO
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codHabilitacionIPS' => $this->codHabilitacionIPS,
                ':nomIPS' => $this->nomIPS,
                ':idIPS' => $this->idIPS
            ]);
        }

        public function toggleStatus() {
            $stmt = $this->conn->prepare("UPDATE ips SET status = NOT status WHERE idIPS = ?");
            return $stmt->execute([$this->idIPS]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM ips WHERE idIPS = ?");
            return $stmt->execute([$this->idIPS]);
        }
    }
}