<?php
// Escudo de seguridad: Si la clase ya fue cargada, no la vuelvas a declarar.
if (!class_exists('Departamentos')) {

    class Departamentos {
        private $conn; 
        public $idDepto, $codDepto, $nomDepto, $status;

        public function __construct($db) { 
            $this->conn = $db; 
        }

        public function read() {
            return $this->conn->query("SELECT * FROM departamentos ORDER BY idDepto DESC");
        }

        public function readOne() {
            $stmt = $this->conn->prepare("SELECT * FROM departamentos WHERE idDepto = ?");
            $stmt->execute([$this->idDepto]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
            $sql = "INSERT INTO departamentos SET codDepto=:codDepto, nomDepto=:nomDepto, status=1";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codDepto' => $this->codDepto,
                ':nomDepto' => $this->nomDepto
            ]);
        }

        public function update() {
            $sql = "UPDATE departamentos SET codDepto=:codDepto, nomDepto=:nomDepto WHERE idDepto=:idDepto"; // NUEVO
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codDepto' => $this->codDepto,
                ':nomDepto' => $this->nomDepto,
                ':idDepto' => $this->idDepto
            ]);
        }

        public function toggleStatus() {
            $stmt = $this->conn->prepare("UPDATE departamentos SET status = NOT status WHERE idDepto = ?");
            return $stmt->execute([$this->idDepto]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM departamentos WHERE idDepto = ?");
            return $stmt->execute([$this->idDepto]);
        }
    }
}