<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/\.blade\.php$/');
$count = 0;
foreach($files as $file) {
    $path = $file->getPathname();
    $content = file_get_contents($path);
    
    // Find <a href="...">...Kembali ke Daftar...</a>
    // We use a regex to match the anchor tag.
    $newContent = preg_replace_callback('/<a\s+href="([^"]+)"[^>]*>.*?Kembali ke Daftar(.*?)\s*<\/a>/is', function($m) {
        $href = $m[1];
        $extraText = trim($m[2]);
        $text = "Kembali ke Daftar " . $extraText;
        $text = trim($text);
        
        // Check if the original string already has 'bg-white', if so, skip (it's already styled)
        if (strpos($m[0], 'bg-white') !== false) {
            return $m[0];
        }

        return '<a href="'.$href.'" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-900 transition-all shadow-sm group mb-4">
    <svg class="w-4 h-4 mr-2 text-slate-500 group-hover:text-slate-700 group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    '.$text.'
</a>';
    }, $content);
    
    if ($content !== $newContent) {
        file_put_contents($path, $newContent);
        $count++;
    }
}
echo "Updated $count files.\n";
