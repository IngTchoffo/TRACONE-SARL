<?php
if (!defined('IN_TRACONE_SITE')) {
    exit('Accès direct interdit');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="<?php echo $site_settings['charset']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="<?php echo $company_info['slogan']; ?>">
    <meta name="theme-color" content="#0056b3">
    
    <title><?php 
        $page_titles = [
            'index.php' => 'Accueil - ' . SITE_NAME,
            'services.php' => 'Nos Services - ' . SITE_NAME,
            'realisations.php' => 'Nos Réalisations - ' . SITE_NAME,
            'about.php' => 'À Propos - ' . SITE_NAME,
            'contact.php' => 'Contact - ' . SITE_NAME
        ];
        $current_page = basename($_SERVER['PHP_SELF']);
        echo $page_titles[$current_page] ?? SITE_NAME . ' - ' . SITE_TAGLINE;
    ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS du Header -->
    <style>
    /* ===== VARIABLES GLOBALES ===== */
    :root {
        --primary: #0056b3;
        --primary-dark: #004494;
        --secondary: #FF8C00;
        --secondary-dark: #e67e00;
        --accent: #00C9A7;
        --dark: #1a365d;
        --darker: #0f2647;
        --light: #f8f9fa;
        --lighter: #f0f4f8;
        --text: #2d3748;
        --text-light: #718096;
        --white: #ffffff;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
        --shadow-xl: 0 20px 60px rgba(0, 0, 0, 0.2);
        --radius: 12px;
        --radius-sm: 8px;
        --radius-lg: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* ===== RESET & BASE ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    html {
        scroll-behavior: smooth;
        -webkit-text-size-adjust: 100%;
    }
    
    body {
        font-family: 'Inter', sans-serif;
        line-height: 1.6;
        color: var(--text);
        overflow-x: hidden;
        background: var(--white);
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        width: 100%;
    }
    
    /* ===== HEADER PRINCIPAL ===== */
    .main-header {
        background: var(--white);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: var(--transition);
    }
    
    .main-header.scrolled {
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
        padding: 5px 0;
    }
    
    .header-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
        position: relative;
    }
    
    /* Logo */
    .logo a {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: var(--dark);
        gap: 12px;
    }
    
    .logo img {
        height: 55px;
        width: auto;
        transition: var(--transition);
    }
    
    .company-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        line-height: 1.2;
    }
    
    .tagline {
        font-size: 0.75rem;
        color: var(--secondary);
        font-weight: 600;
        max-width: 120px;
        line-height: 1.3;
        display: none;
    }
    
    /* Menu mobile */
    .menu-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        flex-direction: column;
        gap: 4px;
        width: 40px;
        height: 40px;
        justify-content: center;
        align-items: center;
        z-index: 1001;
        padding: 8px;
    }
    
    .menu-toggle span {
        width: 24px;
        height: 2px;
        background: var(--dark);
        transition: var(--transition);
        display: block;
        border-radius: 2px;
    }
    
    .menu-toggle.active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }
    
    .menu-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    
    .menu-toggle.active span:nth-child(3) {
        transform: rotate(-45deg) translate(7px, -6px);
    }
    
    /* Navigation */
    .main-nav {
        display: flex;
        align-items: center;
    }
    
    .main-nav ul {
        display: flex;
        list-style: none;
        gap: 25px;
        margin: 0;
        padding: 0;
    }
    
    .main-nav a {
        text-decoration: none;
        color: var(--text);
        font-weight: 500;
        padding: 8px 0;
        position: relative;
        transition: var(--transition);
        font-size: 0.95rem;
    }
    
    .main-nav a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary);
        transition: var(--transition);
    }
    
    .main-nav a:hover,
    .main-nav a.active {
        color: var(--primary);
    }
    
    .main-nav a:hover::after,
    .main-nav a.active::after {
        width: 100%;
    }
    
    .btn-contact {
        background: var(--primary);
        color: white !important;
        padding: 10px 24px !important;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        font-weight: 600;
        border: 2px solid var(--primary);
        margin-left: 10px;
    }
    
    .btn-contact:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 86, 179, 0.3);
    }
    
    /* ===== RESPONSIVE HEADER ===== */
    @media (max-width: 1100px) {
        .header-container {
            padding: 12px 0;
        }
        
        .main-nav ul {
            gap: 18px;
        }
        
        .btn-contact {
            padding: 8px 20px !important;
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 992px) {
        .tagline {
            display: block;
        }
        
        .company-name {
            font-size: 1.3rem;
        }
    }
    
    @media (max-width: 768px) {
        .header-container {
            flex-wrap: wrap;
            padding: 10px 0;
        }
        
        .logo img {
            height: 45px;
        }
        
        .company-name {
            font-size: 1.2rem;
        }
        
        .menu-toggle {
            display: flex;
            order: 1;
        }
        
        .main-nav {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            z-index: 999;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            opacity: 0;
            transform: translateY(-20px);
            transition: var(--transition);
        }
        
        .main-nav.active {
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }
        
        .main-nav ul {
            flex-direction: column;
            gap: 25px;
            text-align: center;
            width: 100%;
        }
        
        .main-nav a {
            font-size: 1.1rem;
            padding: 10px 0;
            display: block;
        }
        
        .btn-contact {
            margin: 20px 0 0 0;
            padding: 12px 30px !important;
            font-size: 1rem;
            width: 80%;
            max-width: 250px;
        }
        
        .header-contacts {
            display: none;
        }
        
        .phone-item-mobile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
            padding: 15px;
            background: var(--lighter);
            border-radius: var(--radius);
            width: 80%;
            max-width: 300px;
        }
        
        .phone-item-mobile .phone-number {
            font-size: 1.1rem;
        }
        
        body.menu-open {
            overflow: hidden;
        }
    }
    
    @media (max-width: 480px) {
        .logo img {
            height: 40px;
        }
        
        .company-name {
            font-size: 1.1rem;
        }
        
        .main-nav a {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 360px) {
        .container {
            padding: 0 15px;
        }
        
        .logo img {
            height: 35px;
        }
        
        .company-name {
            font-size: 1rem;
        }
    }
    </style>
</head>
<body>
    <!-- Header principal -->
    <header class="main-header">
        <div class="container header-container">
            <!-- Logo -->
            <div class="logo">
                <a href="index.php">
                    <img src="images/logo.png" alt="Logo <?php echo SITE_NAME; ?>">
                    <div class="company-name">TRACONE SARL</div>
                    <div class="tagline"><?php echo SITE_TAGLINE; ?></div>
                </a>
            </div>
            
            <!-- Bouton menu mobile -->
            <button class="menu-toggle" aria-label="Menu mobile" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Navigation principale -->
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li>
                        <a href="index.php" class="<?php echo is_current_page('index.php') ? 'active' : ''; ?>">
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a href="services.php" class="<?php echo is_current_page('services.php') ? 'active' : ''; ?>">
                            Services
                        </a>
                    </li>
                    <li>
                        <a href="realisations.php" class="<?php echo is_current_page('realisations.php') ? 'active' : ''; ?>">
                            Réalisations
                        </a>
                    </li>
                    <li>
                        <a href="about.php" class="<?php echo is_current_page('about.php') ? 'active' : ''; ?>">
                            À Propos
                        </a>
                    </li>
                    <li>
                        <a href="contact.php" class="btn-contact">
                            Contact / Devis
                        </a>
                    </li>
                </ul>
                
                
            </nav>
        </div>
    </header>

    <!-- Contenu principal -->
    <main id="main-content">