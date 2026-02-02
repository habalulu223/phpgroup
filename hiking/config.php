<?php
// FILE: config.php

// 1. Database Connection Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'hikingphp'); // Matches your specific database name
define('DB_USER', 'root');      // Default XAMPP user
define('DB_PASS', '');          // Default XAMPP password is empty

// 2. Website URL Settings
define('SITE_NAME', 'HikeBook Cebu');
define('SITE_URL', 'http://localhost/php'); // Matches your specific folder name

// 3. Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 4. Connect to Database (with Error Handling)
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // If connection fails, stop everything and show this message
    die("<div style='padding: 20px; background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; font-family: sans-serif;'>
            <h3>❌ Database Connection Failed</h3>
            <p><strong>Error:</strong> " . $e->getMessage() . "</p>
            <p><strong>Check these 2 things:</strong></p>
            <ol>
                <li>Did you run the SQL code in phpMyAdmin to create the <strong>hikingphp</strong> database?</li>
                <li>Is your XAMPP MySQL server running (green in control panel)?</li>
            </ol>
         </div>");
}

// 5. Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($path) {
    // Ensure we don't double-slash (e.g., http://localhost/php//login.php)
    $url = SITE_URL . '/' . ltrim($path, '/');
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>