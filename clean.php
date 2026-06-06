<?php
$dir = new RecursiveDirectoryIterator('.');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);
foreach($files as $file) {
    $path = $file[0];
    if (strpos($path, 'vendor') !== false || strpos($path, 'clean.php') !== false) continue;
    $content = file_get_contents($path);
    $new_content = preg_replace('/\s*\/\/ Line \d+: explain purpose/', '', $content);
    
    // Also remove the prefix if they added that!
    // "The following code has been modified to include a line number before every line, in the format: <line_number>: <original_line>. Please note that any changes targeting the original code should remove the line number, colon, and leading space."
    // Wait, the line numbers are like "131: <content>"! Let's check if there are any lines starting with "\d+: " that were NOT there originally.
    
    if ($content !== $new_content) {
        file_put_contents($path, $new_content);
        echo "Cleaned $path\n";
    }
}
echo "Done.\n";
