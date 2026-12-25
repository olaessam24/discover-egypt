<?php
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $post_id = (int)$_POST['post_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);
    
    
    if(!empty($name) && !empty($email) && !empty($comment) && $post_id > 0) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$post_id, $name, $email, $comment]);
    }
    
    
    header("Location: post.php?id=" . $post_id);
    exit;
} else {
         
    header("Location: index.php");
    exit;
}
?>