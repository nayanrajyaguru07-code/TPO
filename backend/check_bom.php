<?php
$files = [
    __DIR__ . '/core/Response.php',
    __DIR__ . '/core/Auth.php',
    __DIR__ . '/api/student/jobs.php'
];

foreach ($files as $f) {
    if (!file_exists($f)) {
        echo "Missing: $f\n";
        continue;
    }
    $content = file_get_contents($f);
    $hex = bin2hex(substr($content, 0, 10));
    echo basename($f) . " start hex: " . $hex . "\n";
    if (strpos($hex, '3c3f706870') !== 0) { // <?php in hex
        echo "ALERT: " . basename($f) . " does not start with <?php\n";
    }
}
?>
