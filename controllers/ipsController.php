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
require_once '../models/IPS.php'; 

$action = $_GET['action'] ?? ''; 

try {
    $database = new Database(); 
    $db = $database->getConnection();

    if ($action === 'save') {
        $idIPS = $_POST['idIPS'] ?? ''; 
        $codHabilitacionIPS = $_POST['codHabilitacionIPS'] ?? '';
        $nomIPS = $_POST['nomIPS'] ?? '';
        $status = $_POST['status'] ?? 0; 

        if (empty($idIPS)) {
            // INSERTAR NUEVO
            $query = "INSERT INTO ips (codHabilitacionIPS, nomIPS, status) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codHabilitacionIPS, $nomIPS, $status]); // NUEVO
        } else {
            // ACTUALIZAR EXISTENTE
            $query = "UPDATE ips SET codHabilitacionIPS = ?, nomIPS = ?, status = ? WHERE idIPS = ?"; // NUEVO
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codHabilitacionIPS, $nomIPS, $status, $idIPS]); // NUEVO
        }
        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $idIPS = $_GET['idIPS'] ?? ''; 
        if (!empty($idIPS)) {
            $query = "DELETE FROM ips WHERE idIPS = ?"; 
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$idIPS]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}