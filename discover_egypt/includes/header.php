<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Egypt | Tourism Portal</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --navy: #1a2b3c;      
            --gold: #cda34f;      
            --bg-color: #fcfcfc;  
            --text-dark: #222;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: var(--text-dark); 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
                /* Style Hero Section Background */
        .hero-section {
            /* صورة خلفية احترافية + طبقة كحلي شفافة */
            background: linear-gradient(rgba(26, 43, 60, 0.75), rgba(26, 43, 60, 0.75)), 
                        url('https://images.unsplash.com/photo-1539650116574-8efeb43e2750?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;
            height: 70vh; /* طول القسم */
            min-height: 500px;
            position: relative;
            margin-bottom: 20px;
        }
        
        /* حركة بسيطة للكروت لما تقف عليها */
        .card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        h1, h2, h3, h4, h5, .brand-text { 
            font-family: 'Playfair Display', serif; 
        }

        .content-wrapper { flex: 1; }

        /* Style Logo */
        .brand-text { font-size: 1.5rem; font-weight: 700; color: var(--navy); text-decoration: none; letter-spacing: 1px;}
        .brand-text span { color: var(--gold); }
        
        /* Style Navbar */
        .custom-navbar { background-color: white; padding: 15px 0; border-bottom: 1px solid #eee; }
        .nav-link { color: var(--navy) !important; font-weight: 500; font-size: 0.95rem; margin: 0 10px; position: relative; }
        .nav-link:hover { color: var(--gold) !important; }
        
        /* Style Active */
        .nav-link.active {
            color: var(--gold) !important;
            font-weight: 600;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--gold);
        }
        
        /* active in state mobaile */
        @media (max-width: 991.98px) {
            .nav-link {
                display: inline-block; 
                padding-bottom: 5px;
            }
            .nav-link.active::after {
                width: 100%;
            }
        }

        /* Style Search */
        .nav-search-input {
            width: 150px;
            border-radius: 0;
            border: 1px solid #ccc;
            font-size: 0.85rem;
            padding: 5px 10px;
        }
        .nav-search-input:focus {
            border-color: var(--gold);
            box-shadow: none;
        }
        .nav-search-btn {
            border-radius: 0;
            border: 1px solid #ccc;
            color: var(--navy);
            background: transparent;
            transition: 0.3s;
        }
        .nav-search-btn:hover {
            background-color: var(--gold);
            color: white;
            border-color: var(--gold);
        }
        
        /* Style Footer */
        .custom-footer { background-color: var(--navy); color: #a0aec0; padding: 60px 0 20px; margin-top: 50px; }
        .custom-footer h5 { color: white; font-size: 1.1rem; margin-bottom: 20px; }
        .custom-footer a { color: #a0aec0; text-decoration: none; display: block; margin-bottom: 10px; font-size: 0.9rem; }
        .custom-footer a:hover { color: var(--gold); }
        .footer-bottom { border-top: 1px solid #2d3f50; padding-top: 20px; margin-top: 40px; text-align: center; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="content-wrapper">