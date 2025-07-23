<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header('Location: index.php');
    exit;
}
require_once '../config/db.php';

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo "<script>Swal.fire({icon:'success',title:'Usuario eliminado',text:'El usuario fue eliminado correctamente',confirmButtonText:'Aceptar'});</script>";
    } else {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'No se pudo eliminar el usuario',confirmButtonText:'Aceptar'});</script>";
    }
}

// Agregar usuario
if (isset($_POST['agregar'])) {
    $usuario = $_POST['usuario'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];
    $nombre = $_POST['nombre'];

    $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $check->bind_param('s', $usuario);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $mensaje = "El usuario ya existe.";
        $mensajeTipo = "error";
    } else {
        $sql = "INSERT INTO usuarios (usuario, password, rol, nombre) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssss', $usuario, $password, $rol, $nombre);
        if ($stmt->execute()) {
            $mensaje = "Usuario creado correctamente.";
            $mensajeTipo = "success";
        } else {
            $mensaje = "Error al crear usuario.";
            $mensajeTipo = "error";
        }
    }
}

// Listar usuarios
$usuarios = $conn->query("SELECT * FROM usuarios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h2>Gestión de Usuarios</h2>

        <?php if (isset($mensaje)): ?>
            <script>
                Swal.fire({
                    icon: '<?= $mensajeTipo ?>',
                    title: '<?= $mensajeTipo === "success" ? "¡Éxito!" : "¡Atención!" ?>',
                    text: '<?= $mensaje ?>',
                    confirmButtonText: 'Aceptar'
                });
            </script>
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <input type="text" name="usuario" placeholder="Usuario" required>
                <input type="password" name="password" placeholder="Contraseña" required>
                <select name="rol">
                    <option value="vendedor">Vendedor</option>
                    <option value="admin">Administrador</option>
                </select>
                <input type="text" name="nombre" placeholder="Nombre">
                <button type="submit" name="agregar">Agregar</button>
            </form>
        </div>

        <h3>Lista de usuarios</h3>
        <table>
            <tr><th>Usuario</th><th>Rol</th><th>Nombre</th><th>Acciones</th></tr>
            <?php while ($row = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['usuario']) ?></td>
                <td><?= $row['rol'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td>
                    <button onclick="confirmarEliminacionUsuario(<?= $row['id'] ?>)">Eliminar</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <br><a href="index.php">Volver al panel</a>

    <script>
    function confirmarEliminacionUsuario(id) {
        Swal.fire({
            title: '¿Eliminar usuario?',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'usuarios.php?eliminar=' + id;
            }
        });
    }
    </script>
</body>
</html>
