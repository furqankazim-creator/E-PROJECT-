<?php
// Start session if not already started to access user login state
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Book Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8f9fa; /* Light, clean background */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex-grow: 1; /* Pushes footer to bottom */
        }
        .navbar {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        .navbar-brand { 
            font-weight: 700; 
            color: #4f46e5 !important; /* Premium indigo color */
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 500;
            color: #4b5563 !important;
            transition: color 0.2s ease-in-out;
        }
        .nav-link:hover {
            color: #4f46e5 !important;
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        /* Custom card styling for a premium look */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                📚 Digital Library
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_type'] === 'Admin'): ?>
                            <!-- Admin Navigation Links -->
                            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="manage_books.php">Manage Books</a></li>
                            <li class="nav-item"><a class="nav-link" href="select_winners.php">Competitions</a></li>
                        <?php else: ?>
                            <!-- Member Navigation Links -->
                            <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="books_list.php">Browse Books</a></li>
                            <li class="nav-item"><a class="nav-link" href="essay_writing.php">Writing Contest</a></li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle btn btn-light px-3 rounded-pill" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                👤 <?= htmlspecialchars($_SESSION['full_name'] ?? 'Account'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="logout.php">Sign Out</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Guest Navigation Links -->
                        <li class="nav-item ms-2">
                            <a class="nav-link" href="login.php">Log In</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="nav-link btn btn-primary text-white px-4 rounded-pill shadow-sm" href="register.php">Sign Up Free</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Container (Flex grow to push footer down) -->
    <main class="container mb-5">
