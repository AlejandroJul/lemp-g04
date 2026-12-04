<?php
$host = '172.17.138.157';
$port = 3306;
$db   = 'lemp_g04';
$user = 'app_g04';
$pass = '<CLAVE>';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Error de conexión a la base de datos');
}

return [
    'host' => $host,
    'port' => $port,
    'db'   => $db,
    'user' => $user,
    'pass' => $pass,
    'pdo'  => $pdo,
];

"Comandos que se utilizamos para crearlo/protegerlo en el servidor"
  
  sudo mkdir -p /etc/lemp-g04
sudo nano /etc/lemp-g04/db.php
sudo chown root:www-data /etc/lemp-g04 /etc/lemp-g04/db.php
sudo chmod 640 /etc/lemp-g04/db.php
php -l /etc/lemp-g04/db.php
