# Comandos ejecutados en db-g04 (Servidor de Base de Datos)

## Fase 1: Preparación

Actualizar la lista de paquetes y actualizar el sistema operativo:
```bash
sudo apt update && sudo apt upgrade -y
```

Asignar el nombre de equipo (hostname) correspondiente al grupo 04:
```bash
sudo hostnamectl set-hostname db-g04
```

Configurar la zona horaria a America/Guayaquil:
```bash
sudo timedatectl set-timezone America/Guayaquil
```

Verificar la zona horaria y la conectividad hacia el servidor web (web-g04):
```bash
timedatectl
ping -c 4 172.17.138.140
```

## Fase 2: Servidor de base de datos

Instalar MariaDB Server desde el repositorio oficial de Ubuntu:
```bash
sudo apt install mariadb-server -y
```

Habilitar el inicio automático del servicio y verificar su estado:
```bash
sudo systemctl enable --now mariadb
sudo systemctl status mariadb
```

Ejecutar el asistente de seguridad para eliminar usuarios anónimos, la base test y deshabilitar root remoto (S4):
```bash
sudo mariadb-secure-installation
```

Editar el archivo de configuración de MariaDB para fijar `bind-address` en la IP de `db-g04` y el puerto `3306` (S3):
```bash
sudo nano /etc/mysql/mariadb.conf.d/50-server.cnf
```

Reiniciar MariaDB para aplicar el cambio de `bind-address`:
```bash
sudo systemctl restart mariadb
```

Crear el script `schema.sql` con la base `lemp_g04`, las tablas relacionadas (`categorias` y `libros`) y los registros iniciales:
```bash
nano schema.sql
```

Importar el script `schema.sql` en MariaDB:
```bash
sudo mariadb < schema.sql
```

Ingresar a la consola de MariaDB para crear los usuarios `app_g04` y `admin_g04` restringidos a `172.17.138.140` (S5):
```bash
sudo mariadb
```

Sentencias ejecutadas dentro de MariaDB (las contraseñas reales se omiten por seguridad):
```sql
CREATE USER 'app_g04'@'172.17.138.140' IDENTIFIED BY '<CLAVE>';
GRANT SELECT ON lemp_g04.* TO 'app_g04'@'172.17.138.140';
CREATE USER 'admin_g04'@'172.17.138.140' IDENTIFIED BY '<CLAVE>';
GRANT ALL PRIVILEGES ON lemp_g04.* TO 'admin_g04'@'172.17.138.140';
FLUSH PRIVILEGES;
EXIT;
```

## Fase 6: Seguridad

Crear el archivo de configuración de SSH para deshabilitar el acceso de `root` con `PermitRootLogin no` (S1):
```bash
sudo nano /etc/ssh/sshd_config.d/10-lemp.conf
```

Validar la sintaxis de SSH y reiniciar el servicio:
```bash
sudo sshd -t
sudo systemctl restart ssh
```

Configurar las políticas por defecto del firewall UFW (denegar tráfico entrante, permitir saliente) (S2):
```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
```

Permitir SSH (22/tcp) solo desde la subred `172.17.138.0/24` y MariaDB (3306/tcp) únicamente desde `web-g04`:
```bash
sudo ufw allow from 172.17.138.0/24 to any port 22 proto tcp
sudo ufw allow from 172.17.138.140 to any port 3306 proto tcp
```

Activar el firewall UFW:
```bash
sudo ufw enable
```

## Fase 7: Verificación y pruebas

Comprobar que el acceso SSH para root está deshabilitado (S1):
```bash
sudo sshd -T | grep permitrootlogin
```

Comprobar las reglas activas del firewall UFW (S2):
```bash
sudo ufw status verbose
```

Comprobar que MariaDB escucha solo en la IP de `db-g04` y puerto 3306 (S3):
```bash
sudo ss -tlnp | grep 3306
```

Comprobar que no existen usuarios anónimos ni root remoto (S4):
```bash
sudo mariadb -e "SELECT user, host FROM mysql.user;"
```

Comprobar los privilegios mínimos de los usuarios de base de datos (S5):
```bash
sudo mariadb -e "SHOW GRANTS FOR 'app_g04'@'172.17.138.140';"
sudo mariadb -e "SHOW GRANTS FOR 'admin_g04'@'172.17.138.140';"
```

Reiniciar el servidor para verificar que MariaDB arranca automáticamente sin intervención:
```bash
sudo reboot
```
