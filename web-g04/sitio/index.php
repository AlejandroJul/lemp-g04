<?php // Listado
#Contenido de index.php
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

$filas = $pdo->query("SELECT * FROM libros ORDER BY 1 ASC")->fetchAll();
$columnas = !empty($filas) ? array_keys($filas[0]) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de libros — lemp-g04</title>
    <style>
        :root { --bg: #0f172a; --card: #1e293b; --text: #f8fafc; --muted: #94a3b8; --accent: #38bdf8; --border: #334155; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--text); padding: 2rem; }
        .wrap { max-width: 1000px; margin: 0 auto; background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem 2rem; box-shadow: 0 10px 30px rgba(0,0,0,.35); }
        h1 { margin: 0 0 .25rem; font-size: 1.6rem; }
        .sub { color: var(--muted); margin: 0 0 1.5rem; font-size: .95rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .95rem; }
        th, td { padding: .75rem .9rem; border-bottom: 1px solid var(--border); text-align: left; }
        th { color: var(--accent); font-weight: 600; background: rgba(15,23,42,.45); }
        tr:hover td { background: rgba(255,255,255,.03); }
        .btn { display: inline-block; padding: .35rem .7rem; border-radius: 6px; background: var(--accent); color: #0f172a; font-weight: 600; text-decoration: none; font-size: .85rem; }
        .btn:hover { opacity: .9; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Listado de libros</h1>
        <p class="sub">Base de datos <strong>lemp_g04</strong> · Tabla <strong>libros</strong></p>
        <?php if (empty($filas)): ?>
            <p>No hay registros en la tabla libros.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($columnas as $col): ?>
                                <th><?= htmlspecialchars((string)$col, ENT_QUOTES, 'UTF-8') ?></th>
                            <?php endforeach; ?>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filas as $fila): ?>
                            <?php $pk = reset($fila); ?>
                            <tr>
                                <?php foreach ($fila as $valor): ?>
                                    <td><?= htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') ?></td>
                                <?php endforeach; ?>
                                <td><a class="btn" href="detalle.php?id=<?= urlencode((string)$pk) ?>">Ver detalle</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
#Comando que usamos en web-g04
sudo nano /var/www/lemp-g04/public/index.php
sudo chown -R www-data:www-data /var/www/lemp-g04/public
curl -s -o /dev/null -w "%{http_code}\n" http://localhost/index.php
</html>
