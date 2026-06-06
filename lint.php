<?php
$dir = new RecursiveDirectoryIterator('.');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);
$error = false;
foreach($files as $file) {
    if (strpos($file[0], 'vendor') !== false || strpos($file[0], 'lint.php') !== false) continue;
    $output = [];
    $return_var = 0;
    exec('C:\xampp\php\php.exe -l ' . escapeshellarg($file[0]), $output, $return_var);
    if ($return_var !== 0) {
        echo "Syntax error in {$file[0]}: \n";
        echo implode("\n", $output) . "\n\n";
        $error = true;
    }
}
if (!$error) echo "All PHP files passed linting.\n";
