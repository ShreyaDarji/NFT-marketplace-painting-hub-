<?php 
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: login_admin.php");
    exit;
}
include 'header.php'; ?>

<section>
    <h2>Upload a New Drawing</h2>

    <div class="upload-wrap">
        <form class="upload" action="save_drawing.php" method="post" enctype="multipart/form-data">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Price (₹)</label>
            <input type="number" name="price" required min="0">

            <label>Description</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Choose Image (jpg, png)</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit" class="btn">Upload Drawing</button>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>
