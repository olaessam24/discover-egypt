<?php
session_start();
require_once '../config/database.php';

if(isset($_SESSION['admin_id'])) { 
    header("Location: index.php"); 
    exit; 
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id']; 
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: index.php"); 
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Discover Egypt</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* صورة خلفية احترافية لمصر مع طبقة كحلي شفافة */
            background: linear-gradient(rgba(26, 43, 60, 0.85), rgba(26, 43, 60, 0.85)), 
                        url('https://images.unsplash.com/photo-1539667468225-eebb663053e6?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
        }
        
        .login-card { 
            width: 100%; 
            max-width: 420px; 
            border-radius: 8px; 
            border: none; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            background: white;
            padding: 40px;
        }
        
        h3 { 
            font-family: 'Playfair Display', serif; 
            color: #1a2b3c; 
            font-weight: 700;
        }
        
        .form-control {
            border-radius: 0;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            box-shadow: none;
            border-color: #cda34f;
        }
        
        .btn-login {
            background-color: #1a2b3c;
            color: white;
            border-radius: 0;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        
        .btn-login:hover {
            background-color: #cda34f;
            color: white;
        }
        
        .back-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        
        .back-link:hover {
            color: #1a2b3c;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="text-center mb-4">
            <!-- أيقونة جمالية فوق -->
            <i class="fa-solid fa-earth-africa fa-3x mb-3" style="color: #cda34f;"></i>
            <h3 class="fw-bold">Admin Access</h3>
            <p class="text-muted small mt-2">Sign in to manage Discover Egypt</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger rounded-0 text-center small py-2 border-0">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-login w-100">LOGIN</button>
        </form>
        
        <div class="text-center mt-4">
            <a href="../index.php" class="back-link"><i class="fa-solid fa-arrow-left me-1"></i> Back to Website</a>
        </div>
    </div>
</body>
</html>