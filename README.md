# Proyecto LEMP - Grupo 04

## Integrantes
| Nombre | Rol | Usuario de GitHub |

| Julian Vergara | Coordinación e informe | @AlejandroJul |
| Luis Vaca | Servidor de base de datos | @luisEdu-2005 |
| Miguel Avila | Servidor web y PHP/Seguridad y pruebas | @avilalozada12-wq |

## Servidores
* **web-gNN:** `172.17.138.140` (Nginx, PHP-FPM, sitio PHP, phpMyAdmin)
* **db-gNN:** `172.17.138.157` (MariaDB)

## Arquitectura
El cliente accede por HTTP (puerto 80) a `web-gNN` (`lemp-gNN.internal`). Nginx pasa las peticiones PHP a PHP-FPM mediante socket UNIX, y únicamente `web-gNN` se conecta a `db-gNN` por el puerto 3306.
