<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$conn = $database->getConnection();
$usuarios = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $edad = $_POST['edad'] ?: null;
        $stmt = $conn->prepare("INSERT INTO users (nombre, correo, edad) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $correo, $edad]);
    } elseif (isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $edad = $_POST['edad'] ?: null;
        $stmt = $conn->prepare("UPDATE users SET nombre = ?, correo = ?, edad = ? WHERE id = ?");
        $stmt->execute([$nombre, $correo, $edad, $id]);
    }
} elseif (isset($_GET['eliminar'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['eliminar']]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Gestión de Usuarios</h1>
        <a href="logout.php" class="btn btn-danger mb-3">Cerrar Sesión</a>

        <!-- Formulario para CRUD -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Agregar/Editar Usuario</h5>
                <form method="POST" id="userForm">
                    <input type="hidden" name="accion" id="formAccion" value="crear">
                    <input type="hidden" name="id" id="userId">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo:</label>
                        <input type="email" class="form-control" id="correo" name="correo" required>
                    </div>
                    <div class="mb-3">
                        <label for="edad" class="form-label">Edad:</label>
                        <input type="number" class="form-control" id="edad" name="edad" min="0" max="120">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary ms-2" id="limpiar">Limpiar</button>
                </form>
            </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Lista de Usuarios</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Edad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo $usuario['id']; ?></td>
                                <td><?php echo $usuario['nombre']; ?></td>
                                <td><?php echo $usuario['correo']; ?></td>
                                <td><?php echo $usuario['edad'] ?: '-'; ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning editar-btn" data-id="<?php echo $usuario['id']; ?>">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                    <a href="?eliminar=<?php echo $usuario['id']; ?>" class="btn btn-sm btn-danger ms-2" onclick="return confirm('¿Estás seguro?')">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.editar-btn').on('click', function() {
                let id = $(this).data('id');
                $.get(`index.php?id=${id}`, function(data) {
                    let usuario = data;
                    $('#userId').val(usuario.id);
                    $('#nombre').val(usuario.nombre);
                    $('#correo').val(usuario.correo);
                    $('#edad').val(usuario.edad);
                    $('#formAccion').val('actualizar');
                }, 'json').fail(function() {
                    alert('Error al cargar el usuario');
                });
            });

            $('#limpiar').on('click', function() {
                $('#userForm')[0].reset();
                $('#formAccion').val('crear');
                $('#userId').val('');
            });
        });

        // Cargar datos para edición (simulación simple con GET)
        $(document).ready(function() {
            if (window.location.search.includes('id=')) {
                let id = new URLSearchParams(window.location.search).get('id');
                $.get(`index.php?id=${id}`, function(data) {
                    let usuario = data;
                    $('#userId').val(usuario.id);
                    $('#nombre').val(usuario.nombre);
                    $('#correo').val(usuario.correo);
                    $('#edad').val(usuario.edad);
                    $('#formAccion').val('actualizar');
                }, 'json').fail(function() {
                    alert('Error al cargar el usuario');
                });
            }
        });
    </script>
    <script>
        // Añadir manejo de respuesta JSON para edición
        $(document).ajaxSuccess(function(event, xhr, settings) {
            if (settings.url.includes('?id=')) {
                let usuario = JSON.parse(xhr.responseText);
                $('#userId').val(usuario.id);
                $('#nombre').val(usuario.nombre);
                $('#correo').val(usuario.correo);
                $('#edad').val(usuario.edad);
                $('#formAccion').val('actualizar');
            }
        });
    </script>
</body>
</html>
<?php
// Respuesta JSON para edición
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($usuario) {
        echo json_encode($usuario);
    } else {
        echo json_encode(['error' => 'Usuario no encontrado']);
    }
    exit;
}
?>