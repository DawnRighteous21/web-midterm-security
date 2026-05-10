<?php
require_once __DIR__ . "/../core/db.php";

$db = Database::getConnection();
$mode = $_SESSION["mode"];

$stmt = $db->query(
    "SELECT users.username, comments.content FROM comments JOIN users ON comments.user_id = users.user_id",
);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h4 class="mb-0 fw-bold">Public Comments Board</h4>
            </div>
            <div class="card-body bg-light">
                <p class="text-muted mb-4">Leave a comment below to test XSS execution.</p>

                <div class="list-group">
                    <?php foreach ($comments as $comment): ?>
                        <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm border">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold text-primary"><?= htmlspecialchars(
                                    $comment["username"],
                                ) ?></h6>
                            </div>
                            <p class="mb-1 mt-2 text-dark fs-5">
                                <?php if ($mode === "hardened") {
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
