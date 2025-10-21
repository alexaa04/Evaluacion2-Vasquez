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
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Poppins', sans-serif;
        background: radial-gradient(circle at top left, #1a1a2e, #16213e);
        color: #eee;
        min-height: 100vh;
        padding: 20px;
    }
    .navbar {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(15px);
        padding: 15px 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .navbar span {
        font-size: 1.1rem;
        font-weight: 600;
        color: #00d4ff;
    }
    .navbar a {
        color: #fff;
        text-decoration: none;
        background: rgba(0,212,255,0.2);
        padding: 8px 18px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .navbar a:hover {
        background: #00d4ff;
        color: #111;
    }
    .container {
        max-width: 900px;
        margin: auto;
    }
    .header {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        padding: 35px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    .header h1 {
        color: #00d4ff;
        font-size: 1.8rem;
        margin-bottom: 8px;
    }
    .header p {
        color: #ccc;
        font-size: 0.95rem;
    }
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
        gap: 20px;
    }
    .card {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(8px);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        transition: transform 0.2s ease;
    }
    .card:hover { transform: translateY(-5px); }
    .card h2 {
        color: #00d4ff;
        margin-bottom: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    label {
        display: block;
        margin-bottom: 8px;
        color: #ccc;
        font-weight: 500;
    }
    input {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        background: rgba(255,255,255,0.1);
        color: #eee;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    input:focus {
        outline: none;
        background: rgba(255,255,255,0.15);
        border: 1px solid #00d4ff;
    }
    button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #00d4ff, #0078ff);
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,212,255,0.3);
    }
    .error {
        background: rgba(255,0,0,0.15);
        color: #ff7b7b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #ff4d4d;
    }
    .result {
        background: rgba(0,255,136,0.1);
        border-left: 4px solid #00ff88;
        padding: 20px;
        border-radius: 12px;
        margin-top: 25px;
    }
    .result h3 {
        color: #00ff88;
        margin-bottom: 15px;
    }
    .result-item {
        margin-bottom: 8px;
    }
    .result-item.highlight {
        color: #00e676;
        font-weight: 600;
        font-size: 1.05rem;
    }
    .formula {
        text-align: center;
        color: #aaa;
        font-size: 0.85rem;
        margin-top: 15px;
    }
</style>
</head>
<body>
<div class="navbar">
    <span>📐 Cálculo de Figuras Geométricas</span>
    <a href="dashboard.php">← Volver</a>
</div>

<div class="container">
    <div class="header">
        <h1>Calculadora de Área y Volumen</h1>
        <p>Introduce las medidas de tus figuras para obtener los resultados.</p>
    </div>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="cards-container">
        <div class="card">
            <h2>🛢️ Cilindro</h2>
            <form method="POST">
                <input type="hidden" name="figura" value="cilindro">
                <label for="radio">Radio (r):</label>
                <input type="number" step="0.01" id="radio" name="radio" placeholder="Ej: 5" required>

                <label for="altura">Altura (h):</label>
                <input type="number" step="0.01" id="altura" name="altura" placeholder="Ej: 10" required>

                <button type="submit">Calcular Cilindro</button>
            </form>
        </div>

        <div class="card">
            <h2>▭ Rectángulo</h2>
            <form method="POST">
                <input type="hidden" name="figura" value="rectangulo">
                <label for="base">Base (b):</label>
                <input type="number" step="0.01" id="base" name="base" placeholder="Ej: 8" required>

                <label for="altura_rect">Altura (h):</label>
                <input type="number" step="0.01" id="altura_rect" name="altura_rect" placeholder="Ej: 6" required>

                <button type="submit">Calcular Rectángulo</button>
            </form>
        </div>
    </div>

    <?php if ($resultado): ?>
        <div class="result">
            <?php echo $resultado; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
