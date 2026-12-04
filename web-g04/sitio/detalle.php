#Comandos que usamos 
sudo mkdir -p /var/www/lemp-g04/public
sudo nano /var/www/lemp-g04/public/detalle.php
sudo chown -R www-data:www-data /var/www/lemp-g04/public

#Detalle.php
<?php
$cfg = require '/etc/lemp-g04/db.php';
$pdo = $cfg['pdo'] ?? new PDO(
    "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['db']};charset=utf8mb4",
    $cfg['user'],
    $cfg['pass'],
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    exit('ID no válido');
}

$colInfo = $pdo->query("SHOW COLUMNS FROM libros")->fetchAll();
$pkCol = $colInfo[0]['Field'] ?? 'id';

$stmt = $pdo->prepare("SELECT * FROM libros WHERE `{$pkCol}` = :id");
$stmt->execute([':id' => $id]);
$registro = $stmt->fetch();

if (!$registro) {
    http_response_code(404);
    exit('Registro no encontrado');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle #<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?> — lemp-g04</title>
    <style>
        :root { --bg: #0f172a; --card: #1e293b; --text: #f8fafc; --muted: #94a3b8; --accent: #38bdf8; --border: #334155; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--text); padding: 2rem; }
        .wrap { max-width: 720px; margin: 0 auto; background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem 2rem; box-shadow: 0 10px 30px rgba(0,0,0,.35); }
        h1 { margin: 0 0 1.25rem; font-size: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.25rem; }
        th, td { padding: .7rem .85rem; border-bottom: 1px solid var(--border); text-align: left; }
        th { width: 32%; color: var(--accent); font-weight: 600; }
        .btn { display: inline-block; padding: .5rem .9rem; border-radius: 6px; background: var(--accent); color: #0f172a; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Detalle del libro #<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?></h1>
        <table>
            <?php foreach ($registro as $campo => $valor): ?>
                <tr>
                    <th><?= htmlspecialchars((string)$campo, ENT_QUOTES, 'UTF-8') ?></th>
                    <td><?= htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a class="btn" href="index.php">Volver al listado</a>
    </div>
</body>
</html>
