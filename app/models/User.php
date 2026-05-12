<?php
require_once __DIR__ . "/../core/db.php";

class User
{
    public static function authenticate($username, $password, $mode)
    {
        $db = Database::getConnection();

        if ($mode === "vulnerable") {
            // VULNERABLE: Direct string concatenation
            $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            try {
                $stmt = $db->query($sql);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Throw to the controller to display the MariaDB syntax error for the demo
                throw $e;
            }
        } else {
            // HARDENED: Parameterized Query
            $sql =
                "SELECT * FROM users WHERE username = :username AND password = :password";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $password);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}
