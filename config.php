<?php
// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library');

try {
    // Create PDO connection with better error handling & UTF-8 support
    $dbh = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Enable exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Fetch associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                   // Use native prepared statements
        ]
    );

    // Optional: Uncomment for debugging successful connection
    // echo "Database connected successfully!";

} catch (PDOException $e) {
    // Log error instead of showing to users
    error_log("Database Connection Error: " . $e->getMessage(), 3, __DIR__ . "/error_log.txt");

    // Show friendly message to users
    exit("Database connection failed. Please try again later.");
}
?>
