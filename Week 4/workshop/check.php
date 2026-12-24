<?php
// Temporary: finds why adding a course fails. DELETE this file after use.
ini_set('display_errors', '1');
error_reporting(E_ALL);
require __DIR__ . '/connect.php';
header('Content-Type: text/plain; charset=utf-8');

$dir = __DIR__ . '/uploads';
echo 'uploads folder exists: ', is_dir($dir) ? 'yes' : 'NO', "\n";
echo 'uploads folder writable: ', is_writable($dir) ? 'yes' : 'NO', "\n";
echo 'fileinfo extension: ', class_exists('finfo') ? 'yes' : 'NO', "\n";
echo 'mbstring extension: ', function_exists('mb_strlen') ? 'yes' : 'NO', "\n\n";

echo "Courses columns (name | type | null | key | default | extra)\n";
foreach ($pdo->query('SHOW COLUMNS FROM Courses') as $column) {
    echo implode(' | ', array_map(fn($v) => $v ?? 'none', $column)), "\n";
}
