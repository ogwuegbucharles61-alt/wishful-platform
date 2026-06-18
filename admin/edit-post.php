<?php require_once __DIR__ . "/includes/auth_check.php"; ?>
<?php require __DIR__ . "/includes/header.php"; ?>
<?php require __DIR__ . "/includes/navbar.php"; ?>
<?php require __DIR__ . "/includes/sidebar.php"; ?>
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Edit Post</h4>
    </div>

    <div class="card-body">
    
    <?php 
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            $query = "SELECT * FROM wishful WHERE id = $id";
            $sql = mysqli_query($connection, $query);
            $row = mysqli_fetch_assoc($sql);
        ?>
        <form action="api/edit-post.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="mb-3">
  <label class="form-label">Title</label>
  <input type="text" name="title" class="form-control"
         value="<?php echo htmlspecialchars($row['title']); ?>" required>
</div>

<div class="mb-3">
  <label class="form-label">Image (optional)</label>
  <input type="file" name="image" class="form-control">
</div>

<div class="mb-3">
  <label class="form-label">Who We Are</label>
  <textarea name="content" class="form-control" rows="5" required><?php
    echo htmlspecialchars($row['content']);
  ?></textarea>
</div>

<div class="mb-3">
  <label class="form-label">Our Vision</label>
  <textarea name="vision_content" class="form-control" rows="5"><?php
    echo htmlspecialchars($row['vision_content']);
  ?></textarea>
</div>

<div class="mb-3">
  <label class="form-label">Our History</label>
  <textarea name="history_content" class="form-control" rows="5"><?php
    echo htmlspecialchars($row['history_content']);
  ?></textarea>
</div>

<button type="submit" class="btn btn-success">Update</button>
</form>

        <?php } ?>
    </div>
  </div>
<?php require __DIR__ . "/includes/footer.php"; ?>