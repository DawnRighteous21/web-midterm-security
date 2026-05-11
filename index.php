<?php
session_start();

if (!isset($_SESSION["mode"])) {
    $_SESSION["mode"] = "vulnerable";
}

$route = $_GET["route"] ?? "home";

// Handle branch toggling
if ($route === "toggle_mode" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["mode"] =
        $_SESSION["mode"] === "vulnerable" ? "hardened" : "vulnerable";
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "?route=home"));
    exit();
}

ob_start();
switch ($route) {
    case "home":
        require "app/controllers/HomeController.php";
        break;
    case "login":
        require "app/controllers/LoginController.php";
        break;
        echo '
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="alert alert-info text-center shadow-sm border-0">
                    <h4 class="fw-bold">Login System Coming Soon</h4>
                    <p class="mb-0">This will be the vector for our SQL Injection tests.</p>
                </div>
            </div>
        </div>';
        break;
    default:
        // Modern Bootstrap placeholder for 404 errors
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
