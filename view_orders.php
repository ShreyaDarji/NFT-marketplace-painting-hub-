<?php
session_start();
include 'db.php';

// only admin can access
if (!isset($_SESSION["admin_logged_in"])) {
    die("Access denied. Admin only.");
}
?>

<h2>All Customer Orders</h2>

<?php
$sql = "SELECT orders.id, users.username, drawings.title, orders.quantity, orders.order_date
        FROM orders
        JOIN users ON orders.customer_id = users.id
        JOIN drawings ON orders.drawing_id = drawings.id
        ORDER BY orders.order_date DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Date</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['username']."</td>
                <td>".$row['title']."</td>
                <td>".$row['quantity']."</td>
                <td>".$row['order_date']."</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No orders yet.";
}
?>
