<?php
session_start();

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login_admin.php");
    exit;
}

$index = $_GET["index"];
$file = "comments.json";
$comments = json_decode(file_get_contents($file), true);

unset($comments[$index]);
$comments = array_values($comments);
file_put_contents($file, json_encode($comments, JSON_PRETTY_PRINT));

header("Location: " . $_SERVER["HTTP_REFERER"]);
exit;
?>
