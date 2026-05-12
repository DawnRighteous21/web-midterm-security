<?php
require_once __DIR__ . "/../models/User.php";

$mode = $_SESSION["mode"];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    try {
        // Delegate authentication logic to the Model
        $user = User::authenticate($username, $password, $mode);

        if ($user) {
            $safeUsername =
                $mode === "hardened"
                    ? htmlspecialchars($user["username"])
                    : $user["username"];
            $safeRole =
                $mode === "hardened"
                    ? htmlspecialchars($user["role"])
                    : $user["role"];
            $success =
                "Welcome, " .
                $safeUsername .
                "! You are logged in as: " .
                $safeRole;
        } else {
            $error = "Invalid credentials.";
        }
    } catch (PDOException $e) {
        $error = "SQL Error: " . $e->getMessage();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white border-bottom text-center py-3">
                <h4 class="mb-0 fw-bold">System Login</h4>
            </div>
            <div class="card-body bg-light p-4">

                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm"><?= $success ?></div>
                <?php else: ?>
                    <form method="POST" action="?route=login">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Username</label>
                            <input type="text" name="username" class="form-control shadow-sm" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">Password</label>
                            <input type="password" name="password" class="form-control shadow-sm" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-bold shadow-sm py-2">Authenticate</button>
                    </form>
                <?php endif; ?>

            </div>
            <div class="card-footer bg-white text-center text-muted small py-3">
                <p class="mb-0"><strong>Test Accounts:</strong></p>
                <p class="mb-0">Admin: admin / admin123</p>
                <p class="mb-0">SQLi Payload: admin' OR '1'='1</p>
            </div>
        </div>
    </div>
</div>
