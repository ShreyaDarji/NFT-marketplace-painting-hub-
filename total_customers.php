<?php
session_start();

// Allow only admin
if (!isset($_SESSION["admin_logged_in"])) {
    die("Access denied.");
}

$customer_file = __DIR__ . "/sessions/customers.json";

$customers = file_exists($customer_file) 
    ? json_decode(file_get_contents($customer_file), true) 
    : [];

$total_customers = count($customers);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Total Customers</title>
</head>
<body style="font-family:Arial; padding:40px; background:#f5f5f5;">

<h1>Total Registered Customers: <?php echo $total_customers; ?></h1>
<hr><br>

<?php if ($total_customers == 0): ?>
    <p>No customers registered yet.</p>
<?php else: ?>
<ul style="font-size:18px;">
<?php foreach($customers as $c): ?>
    <li><?php echo $c["email"]; ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<br>
<a href="index.php" style="padding:8px 15px; background:black; color:white; border-radius:6px; text-decoration:none;">Back</a>

</body>
</html>
