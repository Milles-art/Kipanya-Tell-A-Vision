-- Run this once in DBeaver against your MySQL/MariaDB server as an admin user.
-- Then copy .env.example to .env and set DB_PASSWORD to the same password.

CREATE DATABASE IF NOT EXISTS kipanya
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'kipanya'@'localhost' IDENTIFIED BY 'CHANGE_ME_STRONG_PASSWORD';

GRANT ALL PRIVILEGES ON kipanya.* TO 'kipanya'@'localhost';

-- If the app connects from another host/container, also grant that host:
-- CREATE USER IF NOT EXISTS 'kipanya'@'%' IDENTIFIED BY 'CHANGE_ME_STRONG_PASSWORD';
-- GRANT ALL PRIVILEGES ON kipanya.* TO 'kipanya'@'%';

FLUSH PRIVILEGES;
