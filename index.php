<?php
ob_start();
session_start();

// Redirect if not logged in
if (!isset($_SESSION["admin_logged_in"]) && !isset($_SESSION["customer_logged_in"])) {
    header("Location: login_customer.php");
    exit;
}

$is_admin = isset($_SESSION["admin_logged_in"]);

include 'header.php';
?>



<?php if (isset($_SESSION["admin_logged_in"])): ?>
    <div style="text-align:right; margin:20px;">
        <a href="total_customers.php"
           style="background:white;
                  color:black;
                  padding:8px 15px;
                  border-radius:8px;
                  text-decoration:none;
                  font-weight:bold;
                  border:2px solid black;">
            View Customers
        </a>
    </div>
<?php endif; ?>
<a href="admin_customer_orders.php">
    <button style="
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        margin-left: 10px;
    ">
        View All Orders
    </button>
</a>


<?php
// load drawings
$draw_file = __DIR__ . '/drawings.json';
$drawings = file_exists($draw_file) ? json_decode(file_get_contents($draw_file), true) : [];

$comments_file = __DIR__ . '/comments.json';
$comments = file_exists($comments_file) ? json_decode(file_get_contents($comments_file), true) : [];
?>


<section>
    <h2>Available Drawings</h2>

    <?php if (empty($drawings)): ?>
        <div class="card"><p>No drawings yet. <a href="upload.php" class="btn">Upload one</a></p></div>
    <?php else: ?>
        <div class="gallery">
           <?php foreach ($drawings as $index => $d): ?>
            
    <div class="card" 
         draggable="<?php echo isset($_SESSION['admin_logged_in']) ? 'true' : 'false'; ?>" 
         data-index="<?php echo $index; ?>">

                    <div class="thumb">
                        <img src="uploads/<?php echo htmlspecialchars($d['image']); ?>" alt="<?php echo htmlspecialchars($d['title']); ?>"
                             onerror="this.src='https://via.placeholder.com/400x300?text=Image+Not+Found';">
                    </div>
                    <?php
$comment_count = 0;
foreach ($comments as $c) {
    if ($c['drawing_id'] === $d['id']) {
        $comment_count++;
    }
}
?>
<!-- 💬 Comment count with click toggle -->
<div style="color:white; font-size:13px; margin-top:5px; cursor:pointer;"
     onclick="toggleComments('<?php echo $d['id']; ?>')">
    💬 <?php echo $comment_count; ?> comment<?php echo ($comment_count != 1) ? 's' : ''; ?>
</div>

<!-- Hidden comments section (shows when clicked) -->
<div id="comments-<?php echo $d['id']; ?>" style="display:none; background:#222; color:white; padding:10px; border-radius:8px; margin-top:8px;">
    <?php if ($comment_count === 0): ?>
        <p style="color:#aaa;">No comments yet.</p>
    <?php else: ?>
        <?php foreach ($comments as $c): ?>
            <?php if ($c['drawing_id'] === $d['id']): ?>
                <div style="border-bottom:1px solid #444; padding:6px 0;">
                    <strong><?php echo htmlspecialchars($c['user']); ?></strong>:
                    <?php echo htmlspecialchars($c['text']); ?>
                    <br><small style="color:#888;"><?php echo htmlspecialchars($c['time']); ?></small>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>


                    <h3><?php echo htmlspecialchars($d['title']); ?></h3>
                    <div class="price">eth <?php echo htmlspecialchars($d['price']); ?></div>
                    <?php if (isset($_SESSION["admin_logged_in"])): ?>
    <form action="edit_price.php" method="POST" style="margin-top:8px;">
        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
        <input type="number" name="new_price" placeholder="New Price" required 
               style="width:120px; padding:4px; border-radius:6px;">
        <button type="submit" class="btn small">Update Price</button>
    </form>
<?php endif; ?>

                    <div class="desc"><?php echo htmlspecialchars(mb_strimwidth($d['description'],0,80,'...')); ?></div>

                    <div class="actions">
                        <a class="btn" href="view.php?id=<?php echo urlencode($d['id']); ?>">View</a>

                        <!-- Add to cart form -->
                        <form action="cart.php" method="post" style="display:inline-block;">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($d['id']); ?>">
                            <input type="hidden" name="title" value="<?php echo htmlspecialchars($d['title']); ?>">
                            <input type="hidden" name="price" value="<?php echo htmlspecialchars($d['price']); ?>">
                            <input type="hidden" name="image" value="<?php echo htmlspecialchars($d['image']); ?>">
                            <button class="btn secondary" type="submit">Add to Cart</button>
                        </form>
<?php
/*session_start();*/


?>
    <!-- Delete form -->
    <form class="form-delete" action="delete.php" method="post" onsubmit="return confirm('Delete this drawing?');">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($d['id']); ?>">
        <button type="submit">Delete</button>
    </form>
        </div>
        </div>
    <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION["admin_logged_in"])): ?>
<script>
const cards = document.querySelectorAll('.card');
const gallery = document.querySelector('.gallery');
let dragSrc = null;

// Drag events
cards.forEach(card => {
  card.addEventListener('dragstart', e => {
    dragSrc = card;
    e.dataTransfer.effectAllowed = 'move';
    card.style.opacity = '0.5';
  });

  card.addEventListener('dragend', () => {
    card.style.opacity = '1';
  });

  card.addEventListener('dragover', e => e.preventDefault());

  card.addEventListener('drop', e => {
    e.preventDefault();
    if (dragSrc && dragSrc !== card) {
      gallery.insertBefore(dragSrc, card.nextSibling);
      saveNewOrder();
    }
  });
});

// Save order to server
function saveNewOrder() {
  const newOrder = [];
  document.querySelectorAll('.card').forEach(card => {
    newOrder.push(card.dataset.index);
  });

  fetch('save_order.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({order: newOrder})
  })
  .then(r => r.text())
  .then(msg => console.log('✅ Order saved:', msg))
  .catch(err => console.error('Error saving order:', err));
}
</script>
<?php endif; ?>

<script>
function toggleComments(id) {
  const box = document.getElementById("comments-" + id);
  box.style.display = (box.style.display === "none" || box.style.display === "") 
      ? "block" 
      : "none";
}
</script>

</section>

<?php include 'footer.php'; ?>
