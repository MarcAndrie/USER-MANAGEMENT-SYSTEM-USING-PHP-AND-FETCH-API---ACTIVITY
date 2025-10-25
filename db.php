<?php
// Database configuration
define('DB_HOST', 'localhost');      // or 'localhost'
define('DB_NAME', 'user_management'); // your database name
define('DB_USER', 'root');            // default XAMPP username
define('DB_PASS', '');                // default XAMPP password is empty
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a PDO connection (singleton)
 */
function getPDO() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,          // Throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     // Fetch associative arrays by default
            PDO::ATTR_EMULATE_PREPARES => false,                  // Use native prepared statements
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Return a clean JSON response for debugging
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Database connection failed.',
                'details' => $e->getMessage() // You can remove this line in production
            ]);
            exit;
        }
    }

    return $pdo;
}
?>
