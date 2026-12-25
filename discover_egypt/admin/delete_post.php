<?php
require_once 'auth.php';
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();

    if($post) {
        // delete for image from folder uploads
        if(!empty($post['image']) && file_exists('../uploads/' . $post['image'])) {
            unlink('../uploads/' . $post['image']);
        }

        // delete post from database
        $deleteStmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $deleteStmt->execute([$id]);
    }
}

header("Location: posts.php?msg=deleted");
exit;
?>