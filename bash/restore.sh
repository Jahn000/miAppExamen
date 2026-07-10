#!/bin/bash

docker exec -i mariadb mariadb -uroot -proot bd_ventas < backups/backup.sql

echo "Base de datos restaurada correctamente"