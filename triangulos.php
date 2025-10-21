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
        
        // Verificar desigualdad triangular
        if (($lado1 + $lado2 <= $lado3) || ($lado1 + $lado3 <= $lado2) || ($lado2 + $lado3 <= $lado1)) {
            $error = 'Los lados ingresados no forman un triángulo válido. La suma de dos lados debe ser mayor al tercer lado.';
        } else {
            // Clasificar el triángulo
            if ($lado1 == $lado2 && $lado2 == $lado3) {
                $tipo = 'Equilátero';
                $descripcion = 'Los tres lados son iguales';
                $color = '#4caf50';
                $icon = '△';
            } elseif ($lado1 == $lado2 || $lado2 == $lado3 || $lado1 == $lado3) {
                $tipo = 'Isósceles';
                $descripcion = 'Dos lados son iguales';
                $color = '#2196f3';
                $icon = '△';
            } else {
                $tipo = 'Escaleno';
                $descripcion = 'Los tres lados son distintos';
                $color = '#ff9800';
                $icon = '△';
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .navbar {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .navbar a:hover {
            background: white;
            color: #667eea;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 16px;
        }
        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 18px;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #c62828;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .result {
            margin-top: 30px;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .triangle-icon {
            font-size: 120px;
            margin-bottom: 20px;
            display: block;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .triangle-type {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .triangle-description {
            font-size: 18px;
            margin-bottom: 25px;
            opacity: 0.9;
        }
        .measurements {
            background: rgba(255,255,255,0.3);
            padding: 20px;
            border-radius: 8px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .measurement-item {
            text-align: center;
        }
        .measurement-label {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        .measurement-value {
            font-size: 24px;
            font-weight: 700;
        }
        .info-box {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            border-left: 4px solid #2196f3;
        }
        .info-box h3 {
            color: #1565c0;
            margin-bottom: 10px;
        }
        .info-box ul {
            list-style: none;
            padding-left: 0;
        }
        .info-box li {
            padding: 8px 0;
            color: #333;
        }
        .info-box li::before {
            content: "▸ ";
            color: #2196f3;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <span style="color: white; font-weight: 600;">🔺 Clasificación de Triángulos</span>
        <a href="dashboard.php">← Volver al Dashboard</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>Clasificador de Triángulos</h1>
            <p>Ingresa las medidas de los tres lados del triángulo</p>
        </div>

        <div class="card">
            <?php if ($error): ?>
                <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="lado1">Lado 1:</label>
                    <input type="number" step="0.01" id="lado1" name="lado1" 
                           value="<?php echo htmlspecialchars($_POST['lado1'] ?? ''); ?>" 
                           placeholder="Ej: 5" required>
                </div>
                
                <div class="form-group">
                    <label for="lado2">Lado 2:</label>
                    <input type="number" step="0.01" id="lado2" name="lado2" 
                           value="<?php echo htmlspecialchars($_POST['lado2'] ?? ''); ?>" 
                           placeholder="Ej: 5" required>
                </div>
                
                <div class="form-group">
                    <label for="lado3">Lado 3:</label>
                    <input type="number" step="0.01" id="lado3" name="lado3" 
                           value="<?php echo htmlspecialchars($_POST['lado3'] ?? ''); ?>" 
                           placeholder="Ej: 5" required>
                </div>
                
                <button type="submit">🔍 Clasificar Triángulo</button>
            </form>

            <?php if ($resultado): ?>
                <div class="result" style="background: <?php echo $color; ?>; color: white;">
                    <span class="triangle-icon"><?php echo $icon; ?></span>
                    <div class="triangle-type">Triángulo <?php echo $tipo; ?></div>
                    <div class="triangle-description"><?php echo $descripcion; ?></div>
                    
                    <div class="measurements">
                        <div class="measurement-item">
                            <div class="measurement-label">Lado 1</div>
                            <div class="measurement-value"><?php echo $lado1; ?></div>
                        </div>
                        <div class="measurement-item">
                            <div class="measurement-label">Lado 2</div>
                            <div class="measurement-value"><?php echo $lado2; ?></div>
                        </div>
                        <div class="measurement-item">
                            <div class="measurement-label">Lado 3</div>
                            <div class="measurement-value"><?php echo $lado3; ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <h3>ℹ️ Tipos de Triángulos</h3>
                <ul>
                    <li><strong>Equilátero:</strong> Los tres lados son iguales (a = b = c)</li>
                    <li><strong>Isósceles:</strong> Dos lados son iguales (a = b ≠ c)</li>
                    <li><strong>Escaleno:</strong> Los tres lados son diferentes (a ≠ b ≠ c)</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>