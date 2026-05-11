<?php
require_once __DIR__ . "/../core/db.php";

$db = Database::getConnection();
$mode = $_SESSION["mode"];

// 1. CSRF Token Generation
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle new comment submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["content"])) {
    // 2. CSRF Token Validation (Hardened Mode Only)
    if ($mode === "hardened") {
        if (
            !isset($_POST["csrf_token"]) ||
            !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
        ) {
            die('
            <div class="container mt-5">
                <div class="alert alert-danger text-center shadow-sm border-0">
                    <h4 class="fw-bold">403 Forbidden - CSRF Attack Detected</h4>
                    <p class="mb-0">The CSRF token was missing or invalid. Request blocked.</p>
                    <a href="?route=home" class="btn btn-danger mt-3">Return to Home</a>
                </div>
            </div>
            ');
        }
    }

    $content = $_POST["content"];
    $userId = 2; // Hardcoded victim user

    $insertStmt = $db->prepare(
        "INSERT INTO comments (user_id, content) VALUES (:user_id, :content)",
    );
    $insertStmt->bindParam(":user_id", $userId);
    $insertStmt->bindParam(":content", $content);
    $insertStmt->execute();

    header("Location: ?route=home");
    exit();
}

// Fetch all comments
$stmt = $db->query(
    "SELECT users.username, comments.content FROM comments JOIN users ON comments.user_id = users.user_id ORDER BY comments.comment_id DESC",
);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Legacy Search (GET Request)
$searchQuery = $_GET["q"] ?? "";
?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm border-warning mb-4">
            <div class="card-body bg-warning bg-opacity-10">
                <h5 class="fw-bold text-dark mb-1">Legacy Search Feature</h5>
                <p class="small text-muted mb-3">This component simulates a developer oversight (no output encoding) and uses a GET request to bypass the POST-only AI-WAF. It relies entirely on the Content Security Policy (CSP) for defense.</p>

                <form method="GET" action="">
                    <input type="hidden" name="route" value="home">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control shadow-sm border-warning" placeholder="Test the CSP here..." required>
                        <button type="submit" class="btn btn-warning fw-bold shadow-sm">Search</button>
                    </div>
                </form>

                <?php if (!empty($searchQuery)): ?>
                    <div class="mt-3 p-3 bg-white border border-warning rounded shadow-sm">
                        <span class="text-muted small">Search Results For:</span><br>
                        <span class="fs-5"><?= $searchQuery ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body bg-white">
                <form method="POST" action="?route=home">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION[
                        "csrf_token"
                    ] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Post a Secure Comment</label>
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
