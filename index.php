<?php
session_start();
require_once 'db_connect.php';
require_once 'header.php';
?>

<!-- Hero Section with Generated Banner Image -->
<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light rounded-4 shadow-sm" style="background: url('assets/images/digital_library_banner.png') center/cover no-repeat; min-height: 55vh; display: flex; align-items: center; justify-content: center;">
    
    <!-- Dark overlay for text readability -->
    <div style="position: absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.65); border-radius: inherit;"></div>
    
    <div class="col-md-9 p-lg-5 mx-auto my-5 position-relative z-1" style="color: white;">
        <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Welcome to the Digital Library</h1>
        <p class="lead fw-normal mb-5 fs-4 text-white-50" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">A comprehensive E-Book management system where you can browse, read, and order your favorite books across all formats.</p>
        
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow fw-bold" href="register.php" style="background-color: #4f46e5; border: none;">Get Started Free</a>
                <a class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold" href="login.php">Log In</a>
            </div>
        <?php else: ?>
            <a class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow fw-bold" href="<?= $_SESSION['user_type']==='Admin' ? 'admin_dashboard.php' : 'user_dashboard.php' ?>" style="background-color: #4f46e5; border: none;">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5 pb-5 pt-3">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Why Choose Us?</h2>
        <p class="text-muted">Explore the key features of our digital library platform.</p>
    </div>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="display-3 mb-4 mt-2">📚</div>
                <h4 class="fw-bold" style="color: #4f46e5;">Massive Collection</h4>
                <p class="text-muted mb-4 px-2">Explore thousands of books ranging from action to romance, available in PDF, CD and Hard Copy formats.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="display-3 mb-4 mt-2">⏱️</div>
                <h4 class="fw-bold text-success">Writing Contests</h4>
                <p class="text-muted mb-4 px-2">Participate in our strict 3-hour essay and story writing competitions. Test your skills and win exclusive rewards.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 border border-light-subtle" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="display-3 mb-4 mt-2">🚚</div>
                <h4 class="fw-bold text-warning">Fast Delivery</h4>
                <p class="text-muted mb-4 px-2">Order physical hard copies and CDs directly to your doorstep with our integrated, fast shipping tracking system.</p>
            </div>
        </div>
    </div>
</div>

<!-- Special Promotion Section -->
<div class="container mb-5">
