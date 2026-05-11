<?php
session_start();

// 1. Load Environment Variables First
require_once "app/core/config.php";
require_once "app/core/waf.php";

if (!isset($_SESSION["mode"])) {
    $_SESSION["mode"] = "vulnerable";
}
// NEW: Track WAF status independently
if (!isset($_SESSION["waf_enabled"])) {
    $_SESSION["waf_enabled"] = true;
}

$route = $_GET["route"] ?? "home";

// 2. Handle branch toggling
if ($route === "toggle_mode" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["mode"] =
        $_SESSION["mode"] === "vulnerable" ? "hardened" : "vulnerable";
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "?route=home"));
    exit();
}

// Handle WAF toggling (Hardened Mode Only)
if ($route === "toggle_waf" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["waf_enabled"] = !$_SESSION["waf_enabled"];
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "?route=home"));
    exit();
}

// CSP Enforcement (Hardened Mode Only)
if ($_SESSION["mode"] === "hardened") {
    // Tuned CSP: Allows Bootstrap SVGs (data:) and DevTools source maps (connect-src)
    header(
        "Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:; connect-src 'self' https://cdn.jsdelivr.net;",
    );
}

// 3. AI-WAF Middleware Interception (Hardened Mode + WAF Enabled Only)
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    $_SESSION["mode"] === "hardened" &&
    $_SESSION["waf_enabled"] === true
) {
    // Send the entire POST payload to Gemini
    $analysis = AI_WAF::analyze($_POST);

    if (
        $analysis &&
        isset($analysis["is_malicious"]) &&
        $analysis["is_malicious"] === true
    ) {
        // Render a high-priority block page
        require "app/views/layout.php";
        die(
            '
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-danger shadow-lg">
                        <div class="card-header bg-danger text-white fw-bold">
                            ⚠️ AI-WAF SECURITY INTERVENTION
                        </div>
                        <div class="card-body bg-light">
                            <h4 class="text-danger">Malicious Payload Detected</h4>
                            <p>The artificial intelligence firewall has intercepted and neutralized an attack.</p>
                            <hr>
                            <p><strong>Confidence Score:</strong> <span class="badge bg-warning text-dark">' .
                htmlspecialchars($analysis["confidence_score"]) .
                '%</span></p>
                            <p><strong>AI Analysis Reason:</strong> ' .
                htmlspecialchars($analysis["reason"]) .
                '</p>
                            <a href="?route=home" class="btn btn-outline-danger mt-3">Return to Safety</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        '
        );
    }
}

// 4. Standard Routing
ob_start();
switch ($route) {
    case "home":
        require "app/controllers/HomeController.php";
        break;
    case "login":
        require "app/controllers/LoginController.php";
        break;
    default:
        echo '
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="alert alert-danger text-center shadow-sm border-0">
                    <h4 class="fw-bold">404 - Page Not Found</h4>
                    <p class="mb-0">The requested route does not exist.</p>
                </div>
            </div>
        </div>';
        break;
}
$content = ob_get_clean();

require "app/views/layout.php";
