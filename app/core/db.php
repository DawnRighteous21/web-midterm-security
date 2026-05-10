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
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
