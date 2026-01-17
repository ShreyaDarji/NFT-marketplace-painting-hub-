<?php
// cart.php
include 'header.php';

// ensure cart exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $image = $_POST['image'] ?? '';
    $qty = max(1, (int)($_POST['qty'] ?? 1));

    // if exists increment, else push
    $foundIndex = null;
    foreach ($_SESSION['cart'] as $i => $item) {
        if ($item['id'] === $id) { $foundIndex = $i; break; }
    }
    if ($foundIndex !== null) {
        $_SESSION['cart'][$foundIndex]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][] = [
            'id' => $id,
            'title' => $title,
            'price' => $price,
            'image' => $image,
            'quantity' => $qty
        ];
    }

    header('Location: cart.php');
    exit;
}

// remove single item (POST)
if ($action === 'remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    foreach ($_SESSION['cart'] as $i => $item) {
        if ($item['id'] === $id) { unset($_SESSION['cart'][$i]); break; }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}

// clear cart
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

// Display cart
include 'header.php';
$cart = $_SESSION['cart'];
?>

<section>
    <h2>Your Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="card"><p style="color:white;">Your cart is empty. <a href="index.php" class="btn">Shop Now</a></p>
</div>
    <?php else: ?>
        <div class="cart-list">
            <?php $total = 0; foreach ($cart as $item): ?>
                <div class="cart-item">
                    <div style="width:80px;">
                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" style="width:80px;height:60px;object-fit:cover;border-radius:6px;"
                             onerror="this.src='https://via.placeholder.com/80x60?text=NoImg'">
                    </div>
                    <div style="flex:1;">
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <div style="color:var(--muted);">Qty: <?php echo (int)$item['quantity']; ?></div>
                    </div>
                    <div style="text-align:right;">
                        <div>eth <?php echo number_format($item['price'] * $item['quantity'],2); ?></div>
                        <form method="post" action="cart.php" style="margin-top:8px;">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($item['id']); ?>">
                            <button class="btn ghost" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
                <?php $total += $item['price'] * $item['quantity']; ?>
            <?php endforeach; ?>
           <a href="checkout.php?method=online" class="btn">Online Payment</a>

</label>
            <div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center;">
                <div style="font-weight:700;">Total: eth <?php echo number_format($total,2); ?></div>
                <div style="display:flex; gap:10px;">
                    <a class="btn" href="index.php">Continue Shopping</a>
                    <a class="btn secondary" href="cart.php?action=clear">Clear Cart</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

</section>

<?php include 'footer.php'; ?>
