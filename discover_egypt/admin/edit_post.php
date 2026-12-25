<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) { die("Post not found!"); }


$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $content = trim($_POST['content']);
    $image_name = $post['image']; //    

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed)) {
            $new_filename = uniqid('post_') . '.' . $file_ext;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $new_filename)) {
                
                if(!empty($post['image']) && file_exists('../uploads/' . $post['image'])) {
                    unlink('../uploads/' . $post['image']);
                }
                $image_name = $new_filename;
            }
        }
    }

    if(!empty($title) && !empty($content)) {
        $updateStmt = $pdo->prepare("UPDATE posts SET title=?, category_id=?, content=?, image=? WHERE id=?");
        if($updateStmt->execute([$title, $category_id, $content, $image_name, $id])) {
            $msg = "<div class='alert alert-success rounded-0 border-0 shadow-sm'>Post updated successfully!</div>";
            $post['title'] = $title; $post['category_id'] = $category_id; $post['content'] = $content; $post['image'] = $image_name;
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Edit Post</h4>
    <a href="posts.php" class="btn btn-outline-dark rounded-0 px-4 py-2"><i class="fa-solid fa-arrow-left me-2"></i> BACK</a>
</div>

<?= $msg ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Post Title</label>
                        <input type="text" name="title" class="form-control rounded-0" value="<?= htmlspecialchars($post['title']) ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Category</label>
                        <select name="category_id" class="form-select rounded-0" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $post['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Content</label>
                        <textarea name="content" class="form-control rounded-0" rows="6" required><?= htmlspecialchars($post['content']) ?></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-muted small fw-bold">Featured Image</label>
                        <?php if($post['image']): ?>
                            <div class="mb-2">
                                <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" style="height: 80px; border-radius: 4px;" alt="Current Image">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control rounded-0" accept="image/*">
                        <small class="text-muted">Leave empty to keep the current image.</small>
                    </div>

                    <button type="submit" class="btn btn-dark rounded-0 w-100 py-2" style="background-color: #1a2b3c; letter-spacing: 1px;">UPDATE POST</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>