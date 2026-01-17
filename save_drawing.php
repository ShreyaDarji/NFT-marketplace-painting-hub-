<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login_admin.php");
    exit;
}

// save_drawing.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload.php');
    exit;
}

$title = trim($_POST['title'] ?? '');
$price = trim($_POST['price'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '' || $price === '' || !isset($_FILES['image'])) {
    header('Location: upload.php?error=missing');
    exit;
}

// file handling
$uploads_dir = __DIR__ . '/uploads';
if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0755, true);

$origName = $_FILES['image']['name'];
$ext = pathinfo($origName, PATHINFO_EXTENSION);
$unique = time() . '_' . bin2hex(random_bytes(4));
$filename = $unique . '.' . $ext;
$target = $uploads_dir . '/' . $filename;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
    header('Location: upload.php?error=upload');
    exit;
}

// save to JSON
$draw_file = __DIR__ . '/drawings.json';
$data = file_exists($draw_file) ? json_decode(file_get_contents($draw_file), true) : [];
if (!is_array($data)) $data = [];

$new = [
    'id' => $unique,
    'title' => $title,
    'price' => $price,
    'description' => $description,
    'image' => $filename
];

$data[] = $new;
file_put_contents($draw_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: index.php');
exit;
