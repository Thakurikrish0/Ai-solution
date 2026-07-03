<?php
// ============================================================
// includes/header.php
// Reusable header - included on every page
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | AI Solutions' : 'AI Solutions'; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $basePath ?? ''; ?>css/style.css">
</head>
<body>

<!-- ============================================================ -->
<!-- TOP HEADER BAR - Email, Phone, Social Media                  -->
<!-- ============================================================ -->
<div class="top-header">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left: Contact Info -->
            <div class="col-md-6 d-none d-md-flex gap-3">
                <span><i class="bi bi-envelope-fill me-1"></i>ai-solutions.com</span>
                <span><i class="bi bi-telephone-fill me-1"></i>+977 98********0</span>
            </div>
            <!-- Right: Social Icons -->
            <div class="col-md-6 d-flex justify-content-center justify-content-md-end gap-3">
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MAIN NAVIGATION BAR                                           -->
<!-- ============================================================ -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top main-nav">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="<?php echo $basePath ?? ''; ?>index.php">
            <i class="bi bi-cpu-fill me-2"></i>AI<span>Solutions</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'events.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>events.php">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'testimonials.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>testimonials.php">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>"
                       href="<?php echo $basePath ?? ''; ?>contact.php">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
