<?php
// Database configuration
$host = '127.0.0.1'; // or localhost
$dbname = 'e_book';
$username = 'root'; // Default XAMPP username
$password = ''; // Default XAMPP password is empty

try {
    // Create a PDO instance (connect to the database)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // Better security for prepared statements
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
} catch (PDOException $e) {
    // Stop execution and display error message if connection fails
    // In production, you might want to log this error instead of displaying it directly
    error_log("Database connection failed: " . $e->getMessage());
    die("Could not connect to the database. Please try again later.");
}
?>
