<?php
require_once __DIR__ . '/db.php';

// Drop database
if ($conn->query("DROP DATABASE IF EXISTS news")) {
    echo "Database dropped successfully<br>";
} else {
    die("Error dropping database: " . $conn->error);
}

// IMPORTANT: close THIS connection
$conn->close();

// Run migration (migration.php will create its OWN connection)
require __DIR__ . '/migration.php';
