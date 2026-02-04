<?php
$dir = __DIR__;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$found = false;

foreach ($iterator as $file) {
    if ($file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (substr($content, 0, 5) !== '<?php') {
            echo "MATCH: " . $file->getPathname() . " (Starts with: " . bin2hex(substr($content, 0, 5)) . ")\n";
            $found = true;
        }
    }
}

if (!$found) echo "No whitespace issues found.\n";
?>
