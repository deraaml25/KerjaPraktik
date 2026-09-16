<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/\.blade\.php$/'); // default mode is MATCH
$count = 0;
foreach($files as $file) {
    $path = $file->getPathname();
    $content = file_get_contents($path);
    $newContent = preg_replace_callback('/placeholder="([^"]+)"/', function($m) {
        return 'placeholder="' . str_replace('...', '', $m[1]) . '"';
    }, $content);
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        $count++;
    }
}
echo "Updated $count files.\n";
