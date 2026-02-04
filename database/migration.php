<?php

require_once __DIR__ . '/db.php';

// Create database
if (!$conn->query("CREATE DATABASE IF NOT EXISTS news")) {
    die("Error creating database: " . $conn->error);
}

echo "Database created successfully<br>";

// Select database
$conn->select_db("news");


// Categories
$conn->query("
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

$conn->query("
INSERT IGNORE INTO categories (id, name, slug, description)
VALUES (1, 'Uncategorized', 'uncategorized', 'Default category')
");

echo "Categories table ready<br>";

// Users
$conn->query("
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

$hashed = password_hash("admin", PASSWORD_DEFAULT);
$conn->query("
INSERT IGNORE INTO users (id, name, email, password)
VALUES (1, 'admin', 'admin@fake.com', '$hashed')
");

echo "Users table ready<br>";

// Posts
$conn->query("
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('published','draft','archived') DEFAULT 'published',
    category_id INT UNSIGNED DEFAULT 1,
    user_id INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)
");

echo "Posts table ready<br>";

$conn->close();
echo "<a href='home'>GO Home</a>";
