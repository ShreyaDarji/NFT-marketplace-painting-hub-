<?php
session_start();
require_once __DIR__ . "/db.php"; // Database connection

// Allow only admin
if (!isset($_SESSION["admin_logged_in"])) {
    http_response_code(403);
    exit("Access denied");
}

function h($v) {
    return htmlspecialchars($v, ENT_QUOTES, "UTF-8");
}

// ✅ Correct SQL query
$sql = "SELECT id, customer_id, drawing_id, quantity, order_date 
        FROM orders ORDER BY id DESC";


$orders = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - All Orders</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: Poppins, sans-serif;
    background: #111;
    color: #fff;
    padding: 20px;
}
.table-box {
    background: #1a1a1a;
    padding: 20px;
    border-radius: 12px;
    max-width: 1200px;
    margin: auto;
}
h2 {
    margin-bottom: 15px;
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border-bottom: 1px solid #333;
    padding: 10px;
    text-align: left;
}
th {
    background: #222;
    color: #ddd;
}
.item-box {
    background: #222;
    padding: 10px;
    margin: 6px 0;
    border-radius: 6px;
}
.back-btn {
    display:inline-block; 
    margin-top:20px; 
    padding:10px 16px; 
    background:#444; 
    color:white; 
    border-radius:6px; 
    text-decoration:none;
}
</style>
</head>
<body>

<div class="table-box">
    <h2>📦 Customer Orders</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Items</th>
            <th>Total</th>
            <th>Placed On</th>
        </tr>

        <?php while ($o = $orders->fetch_assoc()): ?>
        <?php
            // ✅ Join artworks to show title & price
            $items_sql = "
                SELECT a.title, a.price, oi.quantity
                FROM order_items oi
                JOIN artworks a ON a.art_id = oi.art_id
                WHERE oi.order_id = {$o['id']}
            ";
            $items_res = $conn->query($items_sql);
        ?>
        <tr>
            <td>#<?php echo h($o['id']); ?></td>

            <td>
                <b><?php echo h($o['name']); ?></b><br>
                <?php echo h($o['email']); ?><br>
                <?php echo h($o['phone']); ?><br>
                <small><?php echo nl2br(h($o['address'])); ?></small>
            </td>

            <td>
                <?php while ($it = $items_res->fetch_assoc()): ?>
                    <div class="item-box">
                        <b><?php echo h($it['title']); ?></b><br>
                        eth<?php echo number_format($it['price'], 2); ?> × <?php echo h($it['quantity']); ?>
                    </div>
                <?php endwhile; ?>
            </td>

            <td><b>eth<?php echo number_format($o['total_amount'], 2); ?></b></td>
            <td><?php echo h($o['order_date']); ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a href="index.php" class="back-btn">← Back to Home</a>
</div>

</body>
</html>
