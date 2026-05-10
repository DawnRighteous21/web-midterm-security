<?php
// File: app/core/config.php

function loadEnv($path)
{
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), "#") === 0) {
            continue;
        }
        [$name, $value] = explode("=", $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (
            !array_key_exists($name, $_SERVER) &&
            !array_key_exists($name, $_ENV)
        ) {
            putenv(sprintf("%s=%s", $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Load the variables from the root folder (two directories up from this file)
loadEnv(__DIR__ . "/../../.env");
