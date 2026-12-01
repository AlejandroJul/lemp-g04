# Proyecto LEMP - Grupo 04

## Integrantes
| Nombre | Rol | Usuario de GitHub |

| Julian Vergara | Coordinación e informe | @AlejandroJul |
| Luis Vaca | Servidor de base de datos | @luisEdu-2005 |
| Miguel Avila | Servidor web y PHP  | @avilalozada12-wq |
| Jenniffer Marquez | Seguridad y pruebas | @jmarquezq |

## Servidores
* **web-g04:** `172.17.138.140` (Nginx, PHP-FPM, sitio PHP, phpMyAdmin)
* **db-g04:** `172.17.138.157` (MariaDB)

## Arquitectura
El cliente accede por HTTP (puerto 80) a `web-gNN` (`lemp-gNN.internal`). Nginx pasa las peticiones PHP a PHP-FPM mediante socket UNIX, y únicamente `web-gNN` se conecta a `db-gNN` por el puerto 3306.
