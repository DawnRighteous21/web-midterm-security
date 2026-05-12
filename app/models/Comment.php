<?php
require_once __DIR__ . "/../core/db.php";

class Comment
{
    public static function fetchAll()
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT users.username, comments.content FROM comments JOIN users ON comments.user_id = users.user_id ORDER BY comments.comment_id DESC",
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($userId, $content)
    {
        $db = Database::getConnection();
        $insertStmt = $db->prepare(
            "INSERT INTO comments (user_id, content) VALUES (:user_id, :content)",
        );
        $insertStmt->bindParam(":user_id", $userId);
        $insertStmt->bindParam(":content", $content);
        return $insertStmt->execute();
    }
}
