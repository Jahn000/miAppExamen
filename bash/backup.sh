#!/bin/bash

mkdir -p backups

docker exec mariadb mysqldump -uroot -proot bd_ventas > backups/backup.sql

echo "Backup realizado correctamente"