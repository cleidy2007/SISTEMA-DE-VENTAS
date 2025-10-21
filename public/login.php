<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$usuario = $_POST['usuario'];
	$password = $_POST['password'];
	$sql = "SELECT * FROM usuarios WHERE usuario = ?";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param('s', $usuario);
	$stmt->execute();
	$result = $stmt->get_result();
	if ($row = $result->fetch_assoc()) {
		if (password_verify($password, $row['password'])) {
			$_SESSION['usuario'] = $row['usuario'];
			$_SESSION['rol'] = $row['rol'];
			header('Location: index.php');
			exit;
		} else {
			$error = 'Contraseña incorrecta';
		}
	} else {
		$error = 'Usuario no encontrado';
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Login - Kiosko Barrio</title>
	<link rel="stylesheet" href="../assets/style.css">
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<style>
		body { background: linear-gradient(135deg, #e3f0ff 0%, #f9fbe7 100%); }
	</style>
</head>
<body>
	<div class="login-bg">
		<div class="card card-login" style="padding:32px 24px; max-width:340px;">
			<div class="login-header" style="margin-bottom:10px;">
				<img src="https://cdn-icons-png.flaticon.com/512/295/295128.png" alt="Login" class="login-icon" style="width:56px;height:56px;">
				<h2 style="font-size:1.5rem; margin-bottom:4px; color:#1976d2;">Iniciar Sesión</h2>
			</div>
			<?php if (isset($error)) echo "<div class='mensaje' style='color:#d32f2f; background:#ffeaea; border-radius:6px; padding:7px 0; margin-bottom:10px;'>$error</div>"; ?>
			<form method="POST" style="display:flex;flex-direction:column;gap:12px;align-items:center;">
				<div style="position:relative;width:100%;max-width:260px;">
					<span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#1976d2;font-size:18px;">👤</span>
					<input type="text" name="usuario" placeholder="Usuario" required style="padding-left:34px;">
				</div>
				<div style="position:relative;width:100%;max-width:260px;">
					<span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#1976d2;font-size:18px;">🔒</span>
					<input type="password" name="password" placeholder="Contraseña" required style="padding-left:34px;">
				</div>
				<button type="submit" style="width:100%;max-width:260px;background:linear-gradient(90deg,#1976d2 60%,#64b5f6 100%);color:#fff;font-weight:600;font-size:17px;">Entrar</button>
			</form>
			<?php if (isset($error)) {
				echo "<script>Swal.fire({icon: 'error',title: 'Error',text: '$error',confirmButtonText: 'Aceptar'});</script>";
			} ?>
		</div>
	</div>
</body>
</html>

