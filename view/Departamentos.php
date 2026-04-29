<?php
/**
 * index.php: Panel de control principal con lógica de guardado activa.
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/Database.php';
require_once '../models/Deptos.php';

$db = (new Database())->getConnection();
$departamentos = new Departamentos($db);
$stmt = $departamentos->read(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestión de Departamentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-width: 250px; height: 100vh; background: #212529; color: white; position: sticky; top: 0; }
        .nav-link { color: #adb5bd; padding: 15px; transition: 0.3s; }
        .nav-link:hover { color: white; background: #343a40; }
        .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body class="d-flex">

    <div class="sidebar shadow">
        <div class="p-4 text-center border-bottom border-secondary">
            <h5 class="fw-bold m-0 text-primary">RRHH SYSTEM</h5>
        </div>
        <nav class="nav flex-column mt-3">
            <a class="nav-link " href="../index.php"><i class="fas fa-users me-2"></i> Empleados</a>
            <a class="nav-link active" href="./Departamentos.php"><i class="fa fa-map"></i> Departamentos</a>
            <a class="nav-link " href="./Municipios.php"><i class="fa fa-map-signs"></i> Municipios</a>
            <a class="nav-link " href="./IPS.php"><i class="fa fa-file-text"></i> IPS</a>
            <a class="nav-link text-danger mt-5" href="../controllers/AuthController.php?action=logout">
                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
            </a>
        </nav>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Bienvenido, <span class="text-primary"><?= htmlspecialchars($_SESSION['user_name']) ?></span></h4>
            <button class="btn btn-primary shadow-sm" onclick="openModal()">
                <i class="fas fa-plus me-2"></i> Agregar Departamento
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover m-0" id="departamentosTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Código Dane</th>
                            <th>Nombre de Departamento</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td class="ps-4 fw-medium"><?= $row['codDepto'] ?></td>
                            <td><?= $row['nomDepto'] ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $row['status'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $row['status'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="openModal(<?= $row['idDepto'] ?>)" class="btn btn-sm btn-info text-white shadow-sm">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteDepto(<?= $row['idDepto'] ?>)" class="btn btn-sm btn-danger shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deptoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deptoForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Nuevo Departamento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="idDepto" id="deptoId">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Código DANE</label>
                            <input type="text" name="codDepto" id="codDepto" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nombre de Departamento</label>
                            <input type="text" name="nomDepto" id="nomDepto" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="deptoStatus" value="1" checked>
                            <label class="form-check-label">Departamento Activo</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let myModal;
        let deptoForm;

        document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('deptoModal');
            myModal = new bootstrap.Modal(modalElement);
            deptoForm = document.getElementById('deptoForm');
            
            if(deptoForm) {
                deptoForm.onsubmit = async (e) => {
                    e.preventDefault();
                    const formData = new FormData(deptoForm);
                    if(!formData.has('status')) formData.append('status', '0');

                    try {
                        const resp = await fetch('../controllers/departamentosController.php?action=save', {
                            method: 'POST',
                            body: formData
                        });
                        const res = await resp.json();
                        if(res.status === 'success') {
                            Swal.fire('¡Éxito!', 'Departamento guardado', 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    } catch (err) {
                        Swal.fire('Error', 'No se pudo procesar la solicitud', 'error');
                    }
                };
            }
        });

        function openModal(idDepto = null) {
            if (deptoForm) {
                deptoForm.reset();
                document.getElementById('deptoId').value = idDepto || '';
                document.getElementById('modalTitle').innerText = idDepto ? 'Editar Departamento' : 'Nuevo Departamento';
                document.getElementById('deptoStatus').checked = true;

                if (idDepto) {
                    const row = document.querySelector(`button[onclick="openModal(${idDepto})"]`).closest('tr');
                    document.getElementById('codDepto').value = row.cells[0].innerText;
                    document.getElementById('nomDepto').value = row.cells[1].innerText;
                }
                myModal.show();
            }
        }

        function deleteDepto(idDepto) {
            Swal.fire({
                title: '¿Eliminar Departamento?',
                text: "Esta acción borrará el departamento de la base de datos.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const response = await fetch(`../controllers/departamentosController.php?action=delete&idDepto=${idDepto}`);
                    const res = await response.json();
                    if (res.status === 'success') {
                        Swal.fire('¡Borrado!', 'El registro ha sido eliminado.', 'success').then(() => location.reload());
                    }
                }
            });
        }
    </script>
</body>
</html>