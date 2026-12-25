<?php 
require_once 'auth.php';
require_once '../config/database.php';
include 'includes/admin_header.php';
include 'includes/admin_navbar.php';

// get categries and appered for them in drop down
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $content = trim($_POST['content']);
    $image_name = '';

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed)) {
            
            $new_filename = uniqid('post_') . '.' . $file_ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_name = $new_filename;
            } else {
                $msg = "<div class='alert alert-danger rounded-0'>Failed to upload image.</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger rounded-0'>Invalid image format. Only JPG, PNG, WEBP allowed.</div>";
        }
    }

    if(!empty($title) && !empty($content) && !empty($category_id) && empty($msg)) {
        $stmt = $pdo->prepare("INSERT INTO posts (title, category_id, content, image) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$title, $category_id, $content, $image_name])) {
            $msg = "<div class='alert alert-success rounded-0 border-0 shadow-sm'>Post added successfully!</div>";
        }
    } else if(empty($msg)) {
        $msg = "<div class='alert alert-danger rounded-0'>Please fill in all required fields.</div>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0" style="color: #1a2b3c;">Add New Post</h4>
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
                        <input type="text" name="title" class="form-control rounded-0" placeholder="e.g. The Great Pyramids" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Category</label>
                        <select name="category_id" class="form-select rounded-0" required>
                            <option value="">-- Select a Category --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Content</label>
                        <textarea name="content" class="form-control rounded-0" rows="6" placeholder="Write the post content here..." required></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label text-muted small fw-bold">Featured Image</label>
                        <input type="file" name="image" class="form-control rounded-0" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-dark rounded-0 w-100 py-2" style="background-color: #1a2b3c; letter-spacing: 1px;">SAVE POST</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>