<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Discover Egypt</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .sidebar { 
            min-height: 100vh; 
            background-color: #1a2b3c; 
            width: 260px; 
            position: fixed;
            top: 0;
            left: 0;
            color: white;
        }
        .sidebar-brand { 
            padding: 20px; 
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; 
            text-align: center; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            color: white;
            text-decoration: none;
            display: block;
        }
        .sidebar a { 
            color: #a0aec0; 
            text-decoration: none; 
            padding: 15px 25px; 
            display: block; 
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .sidebar a:hover, .sidebar a.active { 
            background-color: rgba(255,255,255,0.05); 
            color: #cda34f; /* gold */
            border-left: 4px solid #cda34f;
        }
        .sidebar i { width: 25px; }
        
        .main-content { 
            margin-left: 260px; 
            padding: 30px; 
            width: calc(100% - 260px);
        }
        
        .top-bar {
            background: white;
            padding: 15px 30px;
            margin: -30px -30px 30px -30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body></body>