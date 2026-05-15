<?php
require_once __DIR__ . "/../core/db.php";

class User
{
    public static function authenticate($username, $password, $mode)
    {
        $db = Database::getConnection();

        if ($mode === "vulnerable") {
            $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            try {
                $stmt = $db->query($sql);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                throw $e;
            }
        } else {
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
