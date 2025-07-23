<?php
include 'init_session.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Kiosko_Bazar</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        footer {
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            text-align: center;
            padding: 15px 10px;
            position: relative;
            bottom: 0;
            width: 100%;
            margin-top: 30px;
        }

        .footer-content a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        .footer-content a:hover {
            text-decoration: underline;
        }

        /* Aseguramos que el cuerpo no tenga margenes que desalineen el footer */
        body {
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="main-content">
        <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
        <nav class="navbar">
            <div class="nav-container">
                <input type="checkbox" id="menu-toggle" class="menu-toggle">
                <label for="menu-toggle" class="menu-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>
                <div class="nav-links">
                    <a href="productos.php">Productos</a>
                    <a href="ventas.php">Ventas</a>
                    <a href="usuarios.php">Usuarios</a>
                    <a href="reportes.php">Reportes</a>
                    <a href="logout.php">Salir</a>
                </div>
            </div>
        </nav>
        <hr>
        <div class="card card-kiosko">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Kiosko" class="kiosko-img">
            <h2>💪Kiosko_Bazar👌</h2>
            <p>¡Bienvenido al sistema de ventas para kiosko o bazar en Satélite Norte! Administra productos, ventas y reportes de manera fácil y moderna. Ideal para Mypes en Bolivia.</p>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>


</body>
</html>
