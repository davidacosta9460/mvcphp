<?php
/**
 * EmployeeController.php: Gestiona CRUD completo (Crear, Leer, Actualizar, Borrar).
 */
session_start(); 
header('Content-Type: application/json'); 

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']);
    exit();
}

require_once '../config/Database.php'; 
require_once '../models/Mpios.php'; 

$action = $_GET['action'] ?? ''; 

try {
    $database = new Database(); 
    $db = $database->getConnection();

    if ($action === 'save') {
        $idMunicipio = $_POST['idMunicipio'] ?? ''; 
        $codMpio = $_POST['codMpio'] ?? '';
        $nomMpio = $_POST['nomMpio'] ?? '';
        $status = $_POST['status'] ?? 0; 

        if (empty($idMunicipio)) {
            // INSERTAR NUEVO
            $query = "INSERT INTO municipios (codMpio, nomMpio, status) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codMpio, $nomMpio, $status]); // NUEVO
        } else {
            // ACTUALIZAR EXISTENTE
            $query = "UPDATE municipios SET codMpio = ?, nomMpio = ?, status = ? WHERE idMunicipio = ?"; // NUEVO
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codMpio, $nomMpio, $status, $idMunicipio]); // NUEVO
        }
        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $idMunicipio = $_GET['idMunicipio'] ?? ''; 
        if (!empty($idMunicipio)) {
            $query = "DELETE FROM municipios WHERE idMunicipio = ?"; 
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$idMunicipio]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}