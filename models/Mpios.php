<?php
// Escudo de seguridad: Si la clase ya fue cargada, no la vuelvas a declarar.
if (!class_exists('Municipios')) {

    class Municipios {
        private $conn; 
        public $idMunicipio, $codMpio, $nomMpio, $status;

        public function __construct($db) { 
            $this->conn = $db; 
        }

        public function read() {
            return $this->conn->query("SELECT * FROM municipios ORDER BY idMunicipio DESC");
        }

        public function readOne() {
            $stmt = $this->conn->prepare("SELECT * FROM municipios WHERE idMunicipio = ?");
            $stmt->execute([$this->idMunicipio]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function create() {
            $sql = "INSERT INTO municipios SET codMpio=:codMpio, nomMpio=:nomMpio, status=1";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codMpio' => $this->codMpio,
                ':nomMpio' => $this->nomMpio
            ]);
        }

        public function update() {
            $sql = "UPDATE municipios SET codMpio=:codMpio, nomMpio=:nomMpio WHERE idMunicipio=:idMunicipio"; // NUEVO
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':codMpio' => $this->codMpio,
                ':nomMpio' => $this->nomMpio,
                ':idMunicipio' => $this->idMunicipio
            ]);
        }

        public function toggleStatus() {
            $stmt = $this->conn->prepare("UPDATE municipios SET status = NOT status WHERE idMunicipio = ?");
            return $stmt->execute([$this->idMunicipio]);
        }

        public function delete() {
            $stmt = $this->conn->prepare("DELETE FROM municipios WHERE idMunicipio = ?");
            return $stmt->execute([$this->idMunicipio]);
        }
    }
}