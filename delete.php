<?php
include 'header.php';

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login_admin.php");
    exit;
}

// delete.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';
if ($id === '') {
    header('Location: index.php');
    exit;
}

$draw_file = __DIR__ . '/drawings.json';
$temp_file = __DIR__ . '/drawings_tmp.json';

if (!file_exists($draw_file)) {
    header('Location: index.php');
    exit;
}

$lines = json_decode(file_get_contents($draw_file), true);
if (!is_array($lines)) $lines = [];

$found = false;
$new = [];
foreach ($lines as $entry) {
    if (isset($entry['id']) && $entry['id'] === $id) {
        $found = $entry;
        continue; // skip (delete)
    }
    $new[] = $entry;
}

// write updated JSON
file_put_contents($temp_file, json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
rename($temp_file, $draw_file);

// delete image file if exists and is inside uploads
if ($found && !empty($found['image'])) {
    $imgPath = __DIR__ . '/uploads/' . $found['image'];
    if (file_exists($imgPath)) {
        @unlink($imgPath);
    }
}

header('Location: index.php');
exit;
