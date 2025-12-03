<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Student Feedback System'; ?></title>
    
    <!-- Bootstrap 5 LTR -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Inter (Modern & Clean) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --danger: #ef4444;
            --gray-100: #f8fafc;
            --gray-200: #e2e8f0;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --shadow: 0 4px 12px rgba(0,0,0,0.08);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f5f7f9;
            margin: 0;
            padding: 0;
        }

        /* Top Bar */
        .top-bar {
            height: 4px;
            background: linear-gradient(90deg, #4361ee, #3b82f6);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
        }

        /* Navbar */
        .navbar {
            background: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 0.75rem 0;
            margin-top: 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-brand i {
            font-size: 1.6rem;
        }

        .nav-link {
            font-weight: 500;
            color: var(--gray-800) !important;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: var(--transition);
        }

        .nav-link:hover {
            background: var(--gray-100);
            color: var(--primary) !important;
        }

        .nav-link.active {
            background: var(--primary);
            color: white !important;
        }

        .btn-logout {
            background: var(--danger);
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .btn-logout:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* Page Content Padding */
        .content-wrapper {
            min-height: calc(100vh - 80px);
            padding-top: 80px;
            padding-bottom: 60px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }
            .navbar-brand i {
                font-size: 1.4rem;
            }
            .btn-logout {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
            }
        }
    </style>
</head>
<body>

<!-- Top Color Bar -->
<div class="top-bar"></div>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-comments"></i> Feedback System
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- User is logged in -->
                <ul class="navbar-nav me-auto">
                    <?php if ($_SESSION['user_role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="../admin/manage_courses.php">Courses</a></li>
                        <li class="nav-item"><a class="nav-link" href="../admin/manage_instructors.php">Instructors</a></li>
                        <li class="nav-item"><a class="nav-link" href="../admin/reports.php">Reports</a></li>
                    <?php elseif ($_SESSION['user_role'] == 'student'): ?>
                        <li class="nav-item"><a class="nav-link" href="../student/dashboard.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="../student/submit_feedback.php">Submit Feedback</a></li>
                        <li class="nav-item"><a class="nav-link" href="../student/view_feedback.php">My Submissions</a></li>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-logout" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> 
                            Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)
                        </a>
                    </li>
                </ul>
            <?php else: ?>
                <!-- No user logged in (Login page) → Show nothing in navbar -->
                <ul class="navbar-nav ms-auto"></ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Main Content Wrapper -->
<div class="content-wrapper">