<?php
session_start();

// allow only admin
if (!isset($_SESSION["admin_logged_in"])) {
    die("Access denied");
}

$draw_file = __DIR__ . "/drawings.json";
$drawings = json_decode(file_get_contents($draw_file), true);

$id = $_POST["id"];
$new_price = $_POST["new_price"];

// update price
foreach ($drawings as &$d) {
    if ($d["id"] == $id) {
        $d["price"] = $new_price;
        break;
    }
}

// save file
file_put_contents($draw_file, json_encode($drawings, JSON_PRETTY_PRINT));

header("Location: index.php");
exit;
?>
