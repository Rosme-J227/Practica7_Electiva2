<?php
$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$dbAvailable = class_exists('mysqli');
$saved = false;

if ($dbAvailable) {
    $conn = new mysqli($host, $user, $password, $database);
    if ($conn->connect_error) {
        $dbAvailable = false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    if ($name !== '' && $dbAvailable) {
        $stmt = $conn->prepare("CREATE TABLE IF NOT EXISTS names (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL)");
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare("INSERT INTO names (name) VALUES (?)");
        $stmt->bind_param('s', $name);
        if ($stmt->execute()) {
            $saved = true;
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hola</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="app">
        <header class="app-header">
            <div class="status" style="justify-content:center;gap:8px">
                <div class="dot ok"></div>
                <div class="status-text">Conectado a la base de datos</div>
            </div>
        </header>

        <main class="container" style="max-width:520px;grid-template-columns:1fr">
            <section class="card">
                <h1 style="margin:0 0 12px">Hola</h1>
                <form method="post" action="">
                    <label for="name" style="display:block;margin-bottom:8px;color:var(--muted)">Ingrese su nombre</label>
                    <input id="name" name="name" type="text" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e9ee;margin-bottom:12px">
                    <div style="display:flex;gap:8px;align-items:center">
                        <button class="btn" type="submit">Guardar</button>
                        <?php if ($saved): ?>
                            <div class="notice">Guardado</div>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
        </main>

        <footer class="app-footer">
            <small>Hecho con ❤️ · Entorno Docker</small>
        </footer>
    </div>
</body>
</html>
