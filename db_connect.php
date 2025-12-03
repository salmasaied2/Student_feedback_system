<?php
// Database connection settings for XAMPP
$host = 'localhost';          
$db   = 'cit_feedback_db';   // Database Name
$user = 'root';               // Default XAMPP username
$pass = '';                   // Default XAMPP password (empty)
$charset = 'utf8mb4';         

// PDO options for security and error handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Crucial for SQL Injection prevention
];

// Attempt to connect to the database
try {
     // Create a new PDO instance
     $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
     // Connection established successfully, no output needed here
} catch (\PDOException $e) {
     // Handle connection errors
     die("Connection failed: " . $e->getMessage()); 
}
?>