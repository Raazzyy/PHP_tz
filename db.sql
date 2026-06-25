-- Database schema for PHP test assignment: Articles List
-- Ma'lumotlar bazasi jadvali strukturasi

CREATE DATABASE IF NOT EXISTS articles_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE articles_db;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
