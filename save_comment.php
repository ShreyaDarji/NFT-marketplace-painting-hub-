<?php
session_start();

// Allow only logged-in users
if (!isset($_SESSION["customer_logged_in"]) && !isset($_SESSION["admin_logged_in"])) {
    header("Location: login_customer.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $drawing_id = $_POST["drawing_id"];
    $comment_text = trim($_POST["comment"]);

    if ($comment_text === "") {
        header("Location: view.php?id=" . urlencode($drawing_id));
        exit;
    }

    $comments_file = __DIR__ . '/comments.json';
    $comments = file_exists($comments_file) ? json_decode(file_get_contents($comments_file), true) : [];

    $comments[] = [
        "drawing_id" => $drawing_id,
        "user" => $_SESSION["customer_logged_in"] ?? "Admin",
        "text" => $comment_text,
        "time" => date("Y-m-d H:i")
    ];

    file_put_contents($comments_file, json_encode($comments, JSON_PRETTY_PRINT));

    header("Location: view.php?id=" . urlencode($drawing_id));
    exit;
}
?>
