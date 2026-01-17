<?php
session_start();
include 'db.php';

if (!isset($_SESSION["admin_logged_in"])) {
    die("Access denied");
}

// Correct columns from your database
$sql = "SELECT id, customer_id, drawing_id, quantity, order_date 
        FROM orders ORDER BY id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Orders</title>
</head>
<body>

<h2>All Customer Orders</h2>

<?php if ($result->num_rows === 0): ?>
    <p>No orders found.</p>
<?php else: ?>
<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer ID</th>
        <th>Drawing ID</th>
        <th>Quantity</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['customer_id']; ?></td>
            <td><?= $row['drawing_id']; ?></td>
            <td><?= $row['quantity']; ?></td>
            <td><?= $row['order_date']; ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

</body>
</html>
