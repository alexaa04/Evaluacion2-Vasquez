<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$resultado = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $figura = $_POST['figura'] ?? '';
    
    if ($figura === 'cilindro') {
        $radio = $_POST['radio'] ?? '';
        $altura = $_POST['altura'] ?? '';
        
        if (empty($radio) || empty($altura)) {
            $error = 'Por favor, complete todos los campos del cilindro';
        } elseif (!is_numeric($radio) || !is_numeric($altura)) {
            $error = 'Los valores deben ser numéricos';
        } elseif ($radio <= 0 || $altura <= 0) {
            $error = 'Los valores deben ser positivos';
        } else {
            $radio = floatval($radio);
            $altura = floatval($altura);
            $area = 2 * pi() * $radio * ($altura + $radio);
            $volumen = pi() * pow($radio, 2) * $altura;
            
            $resultado = "
                <h3>Resultados del Cilindro 🎯</h3>
                <div class='result-item'>
                    <strong>Radio (r):</strong> {$radio} unidades
                </div>
                <div class='result-item'>
                    <strong>Altura (h):</strong> {$altura} unidades
                </div>
                <div class='result-item highlight'>
                    <strong>Área:</strong> " . number_format($area, 2) . " unidades²
                </div>
                <div class='result-item highlight'>
                    <strong>Volumen:</strong> " . number_format($volumen, 2) . " unidades³
                </div>
                <div class='formula'>
                    <small>Fórmulas: A = 2πr(h+r) | V = πr²h</small>
                </div>
            ";
        }
    } elseif ($figura === 'rectangulo') {
        $base = $_POST['base'] ?? '';
        $altura = $_POST['altura_rect'] ?? '';
        
        if (empty($base) || empty($altura)) {
            $error = 'Por favor, complete todos los campos del rectángulo';
        } elseif (!is_numeric($base) || !is_numeric($altura)) {
            $error = 'Los valores deben ser numéricos';
        } elseif ($base <= 0 || $altura <= 0) {
            $error = 'Los valores deben ser positivos';
        } else {
            $base = floatval($base);
            $altura = floatval($altura);
            $area = $base * $altura;
            $perimetro = 2 * ($base + $altura);
            
            $resultado = "
                <h3>Resultados del Rectángulo 🎯</h3>
                <div class='result-item'>
                    <strong>Base (b):</strong> {$base} unidades
                </div>
                <div class='result-item'>
                    <strong>Altura (h):</strong> {$altura} unidades
                </div>
                <div class='result-item highlight'>
                    <strong>Área:</strong> " . number_format($area, 2) . " unidades²
                </div>
                <div class='result-item highlight'>
                    <strong>Perímetro:</strong> " . number_format($perimetro, 2) . " unidades
                </div>
                <div class='formula'>
                    <small>Fórmulas: A = b·h | P = 2(b+h)</small>
                </div>
            ";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Figuras</title>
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
            max-width: 900px;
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
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card h2 {
            color: #667eea;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .result {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #4caf50;
            margin-top: 20px;
        }
        .result h3 {
            color: #2e7d32;
            margin-bottom: 15px;
        }
        .result-item {
            padding: 8px 0;
            color: #333;
        }
        .result-item.highlight {
            font-size: 18px;
            color: #1b5e20;
            font-weight: 600;
        }
        .formula {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #c8e6c9;
            color: #666;
            text-align: center;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #c62828;
            margin-bottom: 20px;
        }
        .icon {
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <span style="color: white; font-weight: 600;">📐 Cálculo de Figuras Geométricas</span>
        <a href="dashboard.php">← Volver al Dashboard</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>Calculadora de Área y Volumen</h1>
            <p>Ingresa las medidas de las figuras geométricas</p>
        </div>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="cards-container">
            <!-- Cilindro -->
            <div class="card">
                <h2><span class="icon">🛢️</span> Cilindro</h2>
                <form method="POST">
                    <input type="hidden" name="figura" value="cilindro">
                    
                    <div class="form-group">
                        <label for="radio">Radio (r):</label>
                        <input type="number" step="0.01" id="radio" name="radio" placeholder="Ej: 5" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="altura">Altura (h):</label>
                        <input type="number" step="0.01" id="altura" name="altura" placeholder="Ej: 10" required>
                    </div>
                    
                    <button type="submit">Calcular Cilindro</button>
                </form>
            </div>

            <!-- Rectángulo -->
            <div class="card">
                <h2><span class="icon">▭</span> Rectángulo</h2>
                <form method="POST">
                    <input type="hidden" name="figura" value="rectangulo">
                    
                    <div class="form-group">
                        <label for="base">Base (b):</label>
                        <input type="number" step="0.01" id="base" name="base" placeholder="Ej: 8" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="altura_rect">Altura (h):</label>
                        <input type="number" step="0.01" id="altura_rect" name="altura_rect" placeholder="Ej: 6" required>
                    </div>
                    
                    <button type="submit">Calcular Rectángulo</button>
                </form>
            </div>
        </div>

        <?php if ($resultado): ?>
            <div class="card result">
                <?php echo $resultado; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>