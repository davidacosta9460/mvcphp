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
require_once '../models/Deptos.php'; 

$action = $_GET['action'] ?? ''; 

try {
    $database = new Database(); 
    $db = $database->getConnection();

    if ($action === 'save') {
        $idDepto = $_POST['idDepto'] ?? ''; 
        $codDepto = $_POST['codDepto'] ?? '';
        $nomDepto = $_POST['nomDepto'] ?? '';
        $status = $_POST['status'] ?? 0; 

        if (empty($idDepto)) {
            // INSERTAR NUEVO
            $query = "INSERT INTO departamentos (codDepto, nomDepto, status) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codDepto, $nomDepto, $status]); // NUEVO
        } else {
            // ACTUALIZAR EXISTENTE
            $query = "UPDATE departamentos SET codDepto = ?, nomDepto = ?, status = ? WHERE idDepto = ?"; // NUEVO
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$codDepto, $nomDepto, $status, $idDepto]); // NUEVO
        }
        echo json_encode(['status' => $success ? 'success' : 'error']);
    }

    if ($action === 'delete') {
        $idDepto = $_GET['idDepto'] ?? ''; 
        if (!empty($idDepto)) {
            $query = "DELETE FROM departamentos WHERE idDepto = ?"; 
            $stmt = $db->prepare($query);
            $success = $stmt->execute([$idDepto]);
            echo json_encode(['status' => $success ? 'success' : 'error']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}