<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso al Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-dark d-flex align-items-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg rounded-4">
                <div class="card-body p-5 text-center">
                    <h3 class="fw-bold">BIENVENIDO</h3>
                    <form id="loginForm" class="mt-4">
                        <div class="mb-3 text-start">
                            <label class="form-label small fw-bold">USUARIO</label>
                            <input type="text" name="username" class="form-control bg-light" required>
                        </div>
                        <div class="mb-4 text-start">
                            <label class="form-label small fw-bold">CONTRASEÑA</label>
                            <input type="password" name="password" class="form-control bg-light" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">INICIAR SESIÓN</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('loginForm').onsubmit = async (e) => {
    e.preventDefault(); // Evita que el formulario se envíe de forma tradicional.

    const formData = new FormData(e.target);

    try {
        // Enviamos los datos al controlador mediante FETCH (AJAX).
        const response = await fetch('controllers/AuthController.php?action=login', {
            method: 'POST',
            body: formData
        });

        // Convertimos la respuesta a texto primero para poder ver errores de PHP si ocurren.
        const text = await response.text();
        
        try {
            const data = JSON.parse(text); // Intentamos convertir a objeto JSON.
            
            if (data.status === 'success') {
                window.location.href = 'index.php'; // Si todo está ok, vamos al dashboard.
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message });
            }
        } catch (jsonErr) {
            console.error("Respuesta inesperada del servidor:", text);
            Swal.fire({ icon: 'warning', title: 'Error Crítico', text: 'El servidor no respondió un formato válido.' });
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Fallo de Conexión', text: 'No se pudo contactar al servidor.' });
    }
};
</script>
</body>
</html>