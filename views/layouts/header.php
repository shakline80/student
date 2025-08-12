<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?><?= APP_NAME ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <?php if (isset($customCSS)): ?>
        <?php foreach ($customCSS as $css): ?>
            <link rel="stylesheet" href="<?= asset($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="<?= url() ?>" class="logo">
                    <i class="fas fa-car"></i> <?= APP_NAME ?>
                </a>
                
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                    <nav>
                        <ul class="nav-menu">
                            <li><a href="<?= url('dashboard') ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a href="<?= url('students') ?>"><i class="fas fa-user-graduate"></i> Students</a></li>
                            <li><a href="<?= url('instructors') ?>"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li>
                            <li><a href="<?= url('lessons') ?>"><i class="fas fa-calendar-alt"></i> Lessons</a></li>
                            <li><a href="<?= url('invoices') ?>"><i class="fas fa-file-invoice-dollar"></i> Invoices</a></li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle">
                                    <i class="fas fa-user"></i> <?= e($_SESSION['user']['first_name'] ?? 'User') ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?= url('profile') ?>"><i class="fas fa-user-edit"></i> Profile</a></li>
                                    <li><a href="<?= url('settings') ?>"><i class="fas fa-cog"></i> Settings</a></li>
                                    <li><a href="<?= url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Flash Messages -->
            <?php if (hasFlash('success')): ?>
                <?= displayFlash('success', 'alert alert-success') ?>
            <?php endif; ?>
            
            <?php if (hasFlash('error')): ?>
                <?= displayFlash('error', 'alert alert-danger') ?>
            <?php endif; ?>
            
            <?php if (hasFlash('warning')): ?>
                <?= displayFlash('warning', 'alert alert-warning') ?>
            <?php endif; ?>
            
            <?php if (hasFlash('info')): ?>
                <?= displayFlash('info', 'alert alert-info') ?>
            <?php endif; ?>
