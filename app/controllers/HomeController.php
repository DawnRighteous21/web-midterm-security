<?php
require_once __DIR__ . "/../core/db.php";

$db = Database::getConnection();
$mode = $_SESSION["mode"];

// Handle new comment submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["content"])) {
    $content = $_POST["content"];

    // For this demo, we hardcode the user_id to 2 ('victim') so we don't need a complex session manager
    $userId = 2;

    $insertStmt = $db->prepare(
        "INSERT INTO comments (user_id, content) VALUES (:user_id, :content)",
    );
    $insertStmt->bindParam(":user_id", $userId);
    $insertStmt->bindParam(":content", $content);
    $insertStmt->execute();

    // Redirect to prevent form double-submission on page refresh
    header("Location: ?route=home");
    exit();
}

// Fetch all comments (Newest first)
$stmt = $db->query(
    "SELECT users.username, comments.content FROM comments JOIN users ON comments.user_id = users.user_id ORDER BY comments.comment_id DESC",
);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body bg-white">
                <form method="POST" action="?route=home">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Post a Comment</label>
                        <textarea name="content" class="form-control shadow-sm" rows="3" required placeholder="Type your comment or inject a payload here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold shadow-sm w-100">Post Comment</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h4 class="mb-0 fw-bold">Public Comments Board</h4>
            </div>
            <div class="card-body bg-light">
                <div class="list-group">
                    <?php foreach ($comments as $comment): ?>
                        <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm border">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold text-primary"><?= htmlspecialchars(
                                    $comment["username"],
                                ) ?></h6>
                            </div>
                            <p class="mb-1 mt-2 text-dark fs-5">
                                <?php // VULNERABLE: Renders raw HTML/JavaScript
                                // HARDENED: Encodes special characters to neutralize scripts
                                if ($mode === "hardened") {
                                    echo htmlspecialchars(
                                        $comment["content"],
                                        ENT_QUOTES,
                                        "UTF-8",
                                    );
                                } else {
                                    echo $comment["content"];
                                } ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</div>
