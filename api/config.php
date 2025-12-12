<?php
/**
 * Database Configuration
 * Parfum Luxe - Online Perfume Store
 */

// Database credentials
define('DB_HOST', 'localhost');          // Your database host
define('DB_USER', 'root');               // Your database username
define('DB_PASS', '');                   // Your database password
define('DB_NAME', 'parfum_luxe');        // Your database name

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Erreur de connexion: ' . $conn->connect_error]));
}

// Set charset to utf8
$conn->set_charset("utf8");

// Set timezone
date_default_timezone_set('Europe/Paris');

// Headers for JSON responses
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
?>
