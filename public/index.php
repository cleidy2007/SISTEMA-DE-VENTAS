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
    <title>Panel Principal - Sistema de ventas</title>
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
        <div class="header-bar">
            <h1 class="header-title">Sistema de Ventas</h1>
        </div>
        <div class="main-content">
        <div class="card card-kiosko" style="margin-bottom: 32px;">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=400&q=80" alt="Kiosko" class="kiosko-img">
            <h1 style="margin-bottom: 8px;">Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
            <p>¡Gestiona tu tienda de moda de forma moderna y sencilla!</p>
        </div>
        <div class="dashboard-cards">
            <div class="card card-dashboard">
                <a href="productos.php">
                    <div class="icon-dashboard"><span>📦</span></div>
                    <h3>Productos</h3>
                    <p>Gestiona tus productos</p>
                </a>
            </div>
            <div class="card card-dashboard">
                <a href="ventas.php">
                    <div class="icon-dashboard"><span>💸</span></div>
                    <h3>Ventas</h3>
                    <p>Registra y consulta ventas</p>
                </a>
            </div>
            <div class="card card-dashboard">
                <a href="usuarios.php">
                    <div class="icon-dashboard"><span>👤</span></div>
                    <h3>Usuarios</h3>
                    <p>Administra usuarios</p>
                </a>
            </div>
            <div class="card card-dashboard">
                <a href="reportes.php">
                    <div class="icon-dashboard"><span>📊</span></div>
                    <h3>Reportes</h3>
                    <p>Visualiza reportes</p>
                </a>
            </div>
            <div class="card card-dashboard">
                <a href="logout.php">
                    <div class="icon-dashboard"><span>🚪</span></div>
                    <h3>Salir</h3>
                    <p>Cerrar sesión</p>
                </a>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>

</body>
</html>
