<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

putenv('APP_DEBUG=true');
$_ENV['APP_DEBUG'] = 'true';
$_SERVER['APP_DEBUG'] = 'true';

// Laravel ki 500 error screen ko bypass karke exact error print karne ke liye
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        echo "<pre style='background:#111;color:#ff5555;padding:20px;font-size:14px;white-space:pre-wrap;'>";
        echo "FATAL ERROR:\n" . $error['message'] . "\n\n";
        echo "FILE & LINE:\n" . $error['file'] . " (Line: " . $error['line'] . ")";
        echo "</pre>";
    }
});

try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<pre style='background:#111;color:#ff5555;padding:20px;font-size:14px;white-space:pre-wrap;'>";
    echo "ERROR MESSAGE:\n" . $e->getMessage() . "\n\n";
    echo "FILE & LINE:\n" . $e->getFile() . " (Line: " . $e->getLine() . ")\n\n";
    echo "STACK TRACE:\n" . $e->getTraceAsString();
    echo "</pre>";
}