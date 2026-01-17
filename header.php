<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// helper: cart count
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += (int)$item['quantity'];
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>



<!-- ✅ Navigation Section -->
<header class="site-header">
    <nav>
        <!-- your existing nav code -->
         <!-- ✅ Show only WELCOME message at the top -->
<div style="text-align:right; margin:5px 20px; font-weight:100;">
    <?php if(isset($_SESSION["customer_logged_in"])): ?>
        <span style="color:lightgreen;">🛍️ Hello, <?php echo htmlspecialchars($_SESSION["customer_logged_in"]); ?></span>
    <?php elseif(isset($_SESSION["admin_logged_in"])): ?>
        <span style="color:lightgreen;">👑 Welcome, Admin</span>
    <?php endif; ?>
</div>
    </nav>
</header>

<!-- ✅ Keep only Logout below navigation -->

<div style="text-align:right; margin:6px 20px;">
    <?php if(isset($_SESSION["admin_logged_in"]) || isset($_SESSION["customer_logged_in"])): ?>
        <a href="logout.php" class="btn small" style="color:white; text-align:right; margin-right:10px;">Logout</a>
    <?php endif; ?>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>ArtGallery - Sell Drawings</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
      
      <div class="brand" style="display:flex; align-items:center; gap:10px;">
    <img src="uploads/logo.png" alt="ArtGallery Logo" style="width:140px; height:140px; border-radius:50%; ">
    <div style="display:flex; flex-direction:column; line-height:1.2;">
        <a href="index.php" style="text-decoration:none; color:inherit;">
            <h1 style="margin:0; font-size:28px;">ArtGallery</h1>
        </a>
        <p class="tag" style="margin:0; font-size:14px; color:#999;">
            Handmade drawings — buy & support artists
        </p>
    </div>
</div>
<nav class="main-nav">
    <a href="index.php"><u>Home</u></a>
    
    <?php if (isset($_SESSION['admin_logged_in'])): ?>
        <a href="upload.php"><u>Upload New Image</u></a>
    <?php endif; ?>

    <a href="cart.php" class="cart-link">
        <u>Cart</u>
        <span class="cart-count"><?php echo $cart_count; ?></span>
    </a>
    <?php if (isset($_SESSION['admin_logged_in'])): ?>
    <a href="admin_orders.php"><u>All Orders</u></a>
<?php endif; ?>

</nav>

    </div>

<div style="color:black; text-align:right; margin-right:10px;">
    <?php if(!isset($_SESSION["admin_logged_in"])): ?>
        <!--<a href="login_admin.php" class="btn small">Admin Login</a>
    <?php endif; ?>
    
    <a href="login_customer.php" class="btn small">Customer Login</a>-->
</div>

</header>
<main class="container">
