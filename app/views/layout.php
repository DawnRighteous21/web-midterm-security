<?php
$mode = $_SESSION["mode"] ?? "vulnerable";
// Dynamic navbar color based on security mode
$navColor = $mode === "hardened" ? "bg-primary" : "bg-danger";

// Determine WAF button styling
$wafEnabled = $_SESSION["waf_enabled"] ?? true;
$wafStatusText = $wafEnabled ? "ON" : "OFF";
$wafBtnClass = $wafEnabled ? "btn-success" : "btn-secondary";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm - Web Security</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark <?= $navColor ?> shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="?route=home">Security Demo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?route=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?route=login">Login</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <form action="?route=toggle_mode" method="POST" class="m-0">
                        <button type="submit" class="btn btn-light btn-sm fw-bold shadow-sm text-dark">
                            Current Mode: <?= strtoupper($mode) ?>
                        </button>
                    </form>

                    <?php if ($mode === "hardened"): ?>
                    <form action="?route=toggle_waf" method="POST" class="m-0">
                        <button type="submit" class="btn <?= $wafBtnClass ?> btn-sm fw-bold shadow-sm text-white border border-light">
                            AI-WAF: <?= $wafStatusText ?>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>

    <main class="container my-5">
        <?php if (isset($content)) {
            echo $content;
        } ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
