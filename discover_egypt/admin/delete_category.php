<?php
require_once 'auth.php';
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id > 0) {
    // makesure that there are not postes connected with this categry
    $check = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
    $check->execute([$id]);
    
    if($check->fetchColumn() > 0) {
        // if there are postes connected with category , not delet but will message error
        header("Location: categories.php?msg=error");
        exit;
    } else {
        // if not posts conected with ,will deleted
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: categories.php?msg=deleted");
exit;
?>