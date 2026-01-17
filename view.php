<?php
// view.php
include 'header.php';

$id = $_GET['id'] ?? '';
$draw_file = __DIR__ . '/drawings.json';
$drawings = file_exists($draw_file) ? json_decode(file_get_contents($draw_file), true) : [];

$found = null;
foreach ($drawings as $d) {
    if ($d['id'] === $id) { $found = $d; break; }
}
if (!$found) {
    echo '<div class="card"><p>Drawing not found. <a href="index.php" class="btn">Back</a></p></div>';
    include 'footer.php';
    exit;
}
?>

<section>
    <div class="detail">
        <div class="left">
            <img class="full-img" src="uploads/<?php echo htmlspecialchars($found['image']); ?>"
                 onerror="this.src='https://via.placeholder.com/800x600?text=Image+Not+Found';" alt="">
        </div>
        <div class="right">
            <h2><?php echo htmlspecialchars($found['title']); ?></h2>
            <div class="price">eth <?php echo htmlspecialchars($found['price']); ?></div>
            <p class="desc"><?php echo nl2br(htmlspecialchars($found['description'])); ?></p>

            <form action="cart.php" method="post" style="margin-top:12px;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($found['id']); ?>">
                <input type="hidden" name="title" value="<?php echo htmlspecialchars($found['title']); ?>">
                <input type="hidden" name="price" value="<?php echo htmlspecialchars($found['price']); ?>">
                <input type="hidden" name="image" value="<?php echo htmlspecialchars($found['image']); ?>">
                <label>Quantity</label>
                <input type="number" name="qty" value="1" min="1" style="width:100px;">
                <button class="btn" type="submit">Add to Cart</button>
            </form>

            <p style="margin-top:12px;"><a href="index.php" class="btn ghost">Back to Gallery</a></p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<?php
// Load comments
$comments_file = __DIR__ . '/comments.json';
$comments = file_exists($comments_file) ? json_decode(file_get_contents($comments_file), true) : [];

// Filter comments for this drawing
$drawing_comments = array_filter($comments, fn($c) => $c['drawing_id'] === $id);
?>

<div style="margin:40px auto; max-width:700px; background:#111; padding:20px; border-radius:12px; color:white;">
    <h3>💬 Comments</h3>

    <!-- Show existing comments -->
   <?php if (empty($drawing_comments)): ?>
    <p style="color:#aaa;">No comments yet. Be the first to comment!</p>
<?php else: ?>
    <?php foreach ($drawing_comments as $i => $c): ?>
        <div style="border-bottom:1px solid #333; padding:8px 0;">
            <strong><?php echo htmlspecialchars($c['user']); ?></strong>
            <p><?php echo htmlspecialchars($c['text']); ?></p>
            <small><?php echo htmlspecialchars($c['time']); ?></small>

            <?php if (isset($_SESSION["admin_logged_in"])): ?>
                <a href="delete_comment.php?index=<?php echo $i; ?>" style="color:red;">Delete</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

    <!-- Comment form -->
    <?php if (isset($_SESSION["customer_logged_in"]) || isset($_SESSION["admin_logged_in"])): ?>
        <form method="post" action="save_comment.php" style="margin-top:20px;">
            <input type="hidden" name="drawing_id" value="<?php echo htmlspecialchars($id); ?>">
            <textarea name="comment" rows="3" placeholder="Write your comment..." required
                      style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; resize:none;"></textarea>
            <br>
            <button type="submit" class="btn" style="margin-top:8px;">Post Comment</button>
        </form>
    <?php else: ?>
        <p style="color:#ccc;">🔒 Please <a href="login_customer.php" style="color:lightgreen;">login</a> to comment.</p>
    <?php endif; ?>
</div>
