<?php
// File: app/core/db.php

require_once "config.php";

class Database
{
    private static $instance = null;

    public static function getConnection()
    {
        if (self::$instance === null) {
            try {
                // NEW: Fail-proof presentation trigger
                if (
                    isset($_GET["simulate_db_crash"]) &&
                    $_GET["simulate_db_crash"] === "true"
                ) {
                    throw new PDOException(
                        "SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)",
                    );
                }

                $host = $_ENV["DB_HOST"];
                $dbname = $_ENV["DB_NAME"];
                $user = $_ENV["DB_USER"];
                $pass = $_ENV["DB_PASS"];

                // Create a secure PDO connection
                self::$instance = new PDO(
                    "mysql:host=$host;dbname=$dbname",
                    $user,
                    $pass,
                );

                // Set PDO to throw exceptions on errors
                self::$instance->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION,
                );
            } catch (PDOException $e) {
                // Ensure session is started to check the current mode
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $mode = $_SESSION["mode"] ?? "vulnerable";

                if ($mode === "vulnerable") {
                    // VULNERABLE: Prints raw database stack trace to the screen
                    die("Database connection failed: " . $e->getMessage());
                } else {
                    // HARDENED: Logs the real error internally and shows a generic 500 Error Page
                    error_log(
                        "Database connection failed: " . $e->getMessage(),
                    );
                    http_response_code(500);
                    die('
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <title>500 - Internal Server Error</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                    </head>
                    <body class="bg-light d-flex align-items-center justify-content-center vh-100">
                        <div class="text-center">
                            <h1 class="display-1 fw-bold text-danger">500</h1>
                            <h3 class="fw-bold">Internal Server Error</h3>
                            <p class="text-muted">An unexpected database error occurred. The incident has been logged.</p>
                            <a href="?route=home" class="btn btn-outline-dark mt-3">Return to Safety</a>
                        </div>
                    </body>
                    </html>
                    ');
                }
            }
        }
        return self::$instance;
    }
}
