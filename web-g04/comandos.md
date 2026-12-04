# Comandos ejecutados en web-g04
sudo nano /var/www/lemp-g04/public/index.php
sudo chown -R www-data:www-data /var/www/lemp-g04/public
curl -s -o /dev/null -w "%{http_code}\n" http://localhost/index.php
# Comandos — web-g04 y cliente LN1-MAQ20

## 1. Host local y acceso SSH desde LN1-MAQ20 (172.17.44.47)
```bash
echo "172.17.138.140 lemp-g04.internal" | sudo tee -a /etc/hosts
ping -c 2 lemp-g04.internal
ssh mavilal2@172.17.138.140

#Reglas de UFW
sudo ufw allow 80/tcp
sudo ufw allow from 172.17.44.0/24 to any port 22 proto tcp
sudo ufw enable
sudo ufw status verbose

#Despliege de archivos.php
sudo mkdir -p /var/www/lemp-g04/public /etc/lemp-g04
sudo nano /var/www/lemp-g04/public/index.php
sudo nano /var/www/lemp-g04/public/detalle.php
sudo chown -R www-data:www-data /var/www/lemp-g04/public

#Verificación de Nginx y PHP-FPM
sudo nginx -t
sudo systemctl reload nginx
sudo systemctl is-active nginx php8.5-fpm ufw
curl -s -o /dev/null -w "%{http_code}\n" http://localhost/index.php


