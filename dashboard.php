<?php
session_start();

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
    <title>Dashboard Elegante</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eef2f3, #dfe9f3);
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 {
            font-size: 24px;
            color: #1e3c72;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }

        .logout-btn {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(30, 60, 114, 0.3);
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(30, 60, 114, 0.4);
        }

        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .welcome {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome h2 {
            color: #1e3c72;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .welcome p {
            color: #555;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
        }

        .icon {
            font-size: 50px;
            margin-bottom: 20px;
            color: #2a5298;
        }

        .card h3 {
            color: #1e3c72;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .card p {
            color: #555;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 30px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(30, 60, 114, 0.3);
            transition: all 0.3s ease;
        }

        .card a:hover {
            transform: scale(1.07);
            box-shadow: 0 6px 15px rgba(30, 60, 114, 0.4);
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📊 Panel de Control</h1>
        <div class="user-info">
            <span>👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! 👋</h2>
            <p>Has iniciado sesión correctamente en el sistema. Selecciona una opción del menú.</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="icon">📐</div>
                <h3>Ejercicio 2: Figuras</h3>
                <p>Calcula el área y volumen de cilindros y rectángulos</p>
                <a href="figuras.php">Ir al Ejercicio</a>
            </div>

            <div class="card">
                <div class="icon">🔺</div>
                <h3>Ejercicio 3: Triángulos</h3>
                <p>Clasifica triángulos según sus lados</p>
                <a href="triangulos.php">Ir al Ejercicio</a>
            </div>

            <div class="card">
                <div class="icon">👤</div>
                <h3>Mi Perfil</h3>
                <p>Información de usuario y configuración</p>
                <a href="#">Próximamente</a>
            </div>
        </div>
    </div>
</body>
</html>
