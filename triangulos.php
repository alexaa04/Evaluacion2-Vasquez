<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$resultado = '';
$error = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lado1 = $_POST['lado1'] ?? '';
    $lado2 = $_POST['lado2'] ?? '';
    $lado3 = $_POST['lado3'] ?? '';
    
    if (empty($lado1) || empty($lado2) || empty($lado3)) {
        $error = 'Por favor, ingrese los tres lados del triángulo';
    } elseif (!is_numeric($lado1) || !is_numeric($lado2) || !is_numeric($lado3)) {
        $error = 'Los valores deben ser numéricos';
    } elseif ($lado1 <= 0 || $lado2 <= 0 || $lado3 <= 0) {
        $error = 'Los valores deben ser positivos';
    } else {
        $lado1 = floatval($lado1);
        $lado2 = floatval($lado2);
        $lado3 = floatval($lado3);
        
        if (($lado1 + $lado2 <= $lado3) || ($lado1 + $lado3 <= $lado2) || ($lado2 + $lado3 <= $lado1)) {
            $error = 'Los lados ingresados no forman un triángulo válido.';
        } else {
            if ($lado1 == $lado2 && $lado2 == $lado3) {
                $tipo = 'Equilátero';
                $descripcion = 'Los tres lados son iguales';
                $color = '#10B981';
                $icon = '▲';
            } elseif ($lado1 == $lado2 || $lado2 == $lado3 || $lado1 == $lado3) {
                $tipo = 'Isósceles';
                $descripcion = 'Dos lados son iguales';
                $color = '#3B82F6';
                $icon = '△';
            } else {
                $tipo = 'Escaleno';
                $descripcion = 'Los tres lados son distintos';
                $color = '#F59E0B';
                $icon = '▵';
            }
            $resultado = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasificación de Triángulos</title>
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #6366F1, #8B5CF6);
            --card-bg: rgba(255, 255, 255, 0.15);
            --border-glass: rgba(255, 255, 255, 0.25);
        }
        * {
            margin: 0; padding: 0; box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }
        .navbar {
            width: 100%;
            max-width: 900px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-glass);
            border-radius: 12px;
            padding: 15px 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .navbar span {
            font-weight: 600;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar a {
            background: white;
            color: #6366F1;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }
        .navbar a:hover {
            background: #E0E7FF;
        }
        .container {
            width: 100%;
            max-width: 700px;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: fadeIn 0.7s ease;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
        h1 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 2em;
        }
        p {
            text-align: center;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 15px;
        }
        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }
        input:focus {
            box-shadow: 0 0 0 3px rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.9);
            color: #333;
        }
        button {
            width: 100%;
            padding: 15px;
            background: white;
            color: #6366F1;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 17px;
        }
        button:hover {
            background: #E0E7FF;
            transform: scale(1.03);
        }
        .error {
            background: rgba(255, 99, 71, 0.2);
            color: #FFD1D1;
            border-left: 4px solid #EF4444;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .result {
            margin-top: 30px;
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background: rgba(255,255,255,0.2);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .triangle-icon {
            font-size: 90px;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .triangle-type {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0;
        }
        .triangle-description {
            font-size: 18px;
            opacity: 0.9;
        }
        .measurements {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 15px;
        }
        .measurement-item {
            text-align: center;
        }
        .measurement-value {
            font-size: 20px;
            font-weight: 600;
        }
        .info-box {
            margin-top: 35px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 20px;
        }
        .info-box h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #C7D2FE;
        }
        .info-box li {
            margin-bottom: 8px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <span>🔺 Clasificación de Triángulos</span>
        <a href="dashboard.php">Volver</a>
    </div>

    <div class="container">
        <h1>Clasificador de Triángulos</h1>
        <p>Ingresa las medidas de los tres lados para identificar su tipo</p>

        <?php if ($error): ?>
            <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="lado1">Lado 1:</label>
                <input type="number" step="0.01" name="lado1" value="<?php echo htmlspecialchars($_POST['lado1'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="lado2">Lado 2:</label>
                <input type="number" step="0.01" name="lado2" value="<?php echo htmlspecialchars($_POST['lado2'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="lado3">Lado 3:</label>
                <input type="number" step="0.01" name="lado3" value="<?php echo htmlspecialchars($_POST['lado3'] ?? ''); ?>" required>
            </div>
            <button type="submit">Clasificar Triángulo</button>
        </form>

        <?php if ($resultado): ?>
            <div class="result" style="border-top: 5px solid <?php echo $color; ?>;">
                <div class="triangle-icon" style="color: <?php echo $color; ?>;"><?php echo $icon; ?></div>
                <div class="triangle-type" style="color: <?php echo $color; ?>;">Triángulo <?php echo $tipo; ?></div>
                <div class="triangle-description"><?php echo $descripcion; ?></div>
                <div class="measurements">
                    <div class="measurement-item">
                        <div>Lado 1</div>
                        <div class="measurement-value"><?php echo $lado1; ?></div>
                    </div>
                    <div class="measurement-item">
                        <div>Lado 2</div>
                        <div class="measurement-value"><?php echo $lado2; ?></div>
                    </div>
                    <div class="measurement-item">
                        <div>Lado 3</div>
                        <div class="measurement-value"><?php echo $lado3; ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <h3>📘 Tipos de Triángulos</h3>
            <ul>
                <li><b>Equilátero:</b> los tres lados son iguales.</li>
                <li><b>Isósceles:</b> dos lados son iguales.</li>
                <li><b>Escaleno:</b> los tres lados son diferentes.</li>
            </ul>
        </div>
    </div>
</body>
</html>
