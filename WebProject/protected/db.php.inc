<?php
// Database connection constants
define('DBHOST', 'localhost');
define('DBNAME', 'project');
define('DBUSER', 'root');
define('DBPASS', '');

// Define the connection string
define('DBCONNSTRING', "mysql:host=" . DBHOST . ";dbname=" . DBNAME);

// Create the PDO instance for database connection
try {
    $pdo = new PDO(DBCONNSTRING, DBUSER, DBPASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}
?>
