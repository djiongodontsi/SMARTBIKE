<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="images/jpg" href="images/4.jpg">
    <title>SmartBike </title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Header principal -->
    <header class="main-header">
        <div class="container header-container">
            <!-- Logo -->
            <div class="logo">
                <a href="index.php">
                    <img src="images/4.jpg" alt="" class="logo-img">
                    <span class="logo-text">SmartBike</span>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="main-nav">
                <?php include 'includes/nav_utilisateur.php'; ?>
            </nav>

            <!-- Menu mobile -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Menu mobile -->
    <div class="mobile-menu" id="mobileMenu">
        <?php include 'includes/nav_utilisateur.php'; ?>
    </div>

    <!-- Contenu principal -->
    <main class="main-content"></main>