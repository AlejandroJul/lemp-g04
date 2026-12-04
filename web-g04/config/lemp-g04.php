<?php // Configuracion phpMyAdmin
#Comando para probar y validar el servidor
php -v
sudo systemctl status php8.5-fpm
curl -s -o /dev/null -w "%{http_code}\n" http://localhost/index.php

#Codigo php
<?php
$config = require __DIR__ . '/db.php';
echo "Configuración cargada para la base de datos: " . htmlspecialchars($config['db'], ENT_QUOTES, 'UTF-8');
