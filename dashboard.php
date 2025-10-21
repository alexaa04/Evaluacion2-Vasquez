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
    <title>Panel Moderno</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #101820, #1c2541, #3a506b);
            color: #f1f1f1;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 100;
        }

        .navbar h1 {
            font-size: 22px;
            letter-spacing: 0.5px;
            color: #ffffff;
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
            padding: 10px 20px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
        }

        /* CONTENEDOR PRINCIPAL */
        .container {
            max-width: 1300px;
            margin: 60px auto;
            padding: 0 25px;
        }

        .welcome {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 4px 25px rgba(0,0,0,0.25);
            animation: fadeIn 0.8s ease;
        }

        .welcome h2 {
            font-size: 28px;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d1d1d1;
            font-size: 15px;
        }

        /* TARJETAS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            color: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.25);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.35);
        }

        .icon {
            font-size: 60px;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card h3 {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .card p {
            color: #ccc;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 30px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .card a:hover {
            transform: scale(1.07);
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* SCROLLBAR ELEGANTE */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #101820;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>⚡ Castor Dashboard</h1>
        <div class="user-info">
            <span>👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! Alexandra</h2>
            <p>Has iniciado sesión correctamente. Explora las secciones del panel para continuar.</p>
        </div>

        <div class="cards">
            <div class="card">
                <div class="icon">📐</div>
                <h3>Ejercicio 2: Figuras</h3>
                <p>Calcula el área y volumen de cilindros y rectángulos.</p>
                <a href="figuras.php">Ir al Ejercicio</a>
            </div>

            <div class="card">
                <div class="icon">🔺</div>
                <h3>Ejercicio 3: Triángulos</h3>
                <p>Clasifica triángulos según sus lados.</p>
                <a href="triangulos.php">Ir al Ejercicio</a>
            </div>

            <div class="card">
                <div class="icon">👤</div>
                <h3>Mi Perfil</h3>
                <p>Información personal y configuración de cuenta.</p>
                <a href="#">Próximamente</a>
            </div>
        </div>
    </div>
</body>
</html>
