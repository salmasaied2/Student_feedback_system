<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

try {
    $total_feedback_stmt = $pdo->query("SELECT COUNT(*) FROM feedback");
    $total_feedback = $total_feedback_stmt->fetchColumn();
} catch (PDOException $e) {
    $total_feedback = 'Error loading data.';
}

include '../includes/header.php'; 
?>

<style>
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --gray-100: #f8fafc;
        --gray-200: #e2e8f0;
        --gray-600: #475569;
        --gray-800: #1e293b;
        --shadow: 0 10px 25px rgba(0,0,0,0.08);
        --radius: 16px;
        --transition: all 0.3s ease;
    }

    .admin-header {
        text-align: center;
        margin: 2rem 0 3rem;
        animation: fadeInDown 0.6s ease-out;
    }

    .admin-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.5rem;
    }

    .admin-header .lead {
        font-size: 1.1rem;
        color: var(--gray-600);
        max-width: 700px;
        margin: 0 auto;
    }

    .admin-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--danger), var(--primary));
        border: none;
        border-radius: 2px;
        width: 140px;
        margin: 1.5rem auto;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        max-width: 1000px;
        margin: 0 auto 3rem;
        padding: 0 1rem;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease-out both;
        position: relative;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .stat-header {
        padding: 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .stat-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.15);
        transform: rotate(25deg);
        transition: var(--transition);
    }

    .stat-card:hover .stat-header::before {
        transform: rotate(25deg) scale(1.1);
    }

    .stat-header i {
        font-size: 2.2rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }

    .stat-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .stat-body {
        padding: 1.5rem;
        text-align: center;
    }

    .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--gray-800);
        margin: 0.5rem 0;
        line-height: 1;
    }

    .stat-footer {
        padding: 1rem 1.5rem;
        background: var(--gray-100);
        border-top: 1px solid var(--gray-200);
        text-align: center;
    }

    .stat-footer a {
        color: var(--gray-600);
        font-weight: 500;
        text-decoration: none;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .stat-footer a:hover {
        color: var(--primary);
    }

    .action-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .action-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 2rem;
        text-align: center;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out both;
        animation-delay: calc(0.1s * var(--i));
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--card-color);
        transition: var(--transition);
    }

    .action-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .action-card:hover::before {
        width: 100%;
        opacity: 0.1;
    }

    .action-card i {
        font-size: 3rem;
        color: var(--card-color);
        opacity: 0.15;
        margin-bottom: 1rem;
    }

    .action-card h5 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0 0 0.75rem;
        color: var(--card-color);
    }

    .action-card p {
        color: var(--gray-600);
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .action-card .btn {
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 12px;
        min-width: 180px;
        border: 2px solid var(--card-color);
        color: var(--card-color);
        background: transparent;
        transition: var(--transition);
    }

    .action-card .btn:hover {
        background: var(--card-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card-courses {
        --card-color: var(--danger);
    }

    .card-instructors {
        --card-color: var(--success);
    }

    .card-reports {
        --card-color: var(--primary);
        --i: 1;
    }

    .card-courses {
        --i: 2;
    }

    .card-instructors {
        --i: 3;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .admin-header h1 { font-size: 2rem; }
        .stats-grid, .action-cards { grid-template-columns: 1fr; padding: 0 1.5rem; }
        .stat-number { font-size: 2.2rem; }
    }
</style>

<div class="container-fluid">
    <!-- Admin Welcome -->
    <div class="admin-header">
        <h1>Welcome, Admin User</h1>
        <hr>
    </div>

    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card card-reports" style="--i: 1;">
            <div class="stat-header" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                <i class="fas fa-chart-line"></i>
                <h5>Total Submissions</h5>
            </div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_feedback; ?></div>
                <p>Feedback entries in the system</p>
            </div>
            <div class="stat-footer">
                <a href="reports.php">View Detailed Reports</a>
            </div>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="action-cards">
        <!-- Manage Courses -->
        <div class="action-card card-courses" style="--i: 2;">
            <i class="fas fa-book"></i>
            <h5>Manage Courses</h5>
            <a href="manage_courses.php" class="btn">Go to Management</a>
        </div>

        <!-- Manage Instructors -->
        <div class="action-card card-instructors" style="--i: 3;">
            <i class="fas fa-chalkboard-teacher"></i>
            <h5>Manage Instructors</h5>
            <a href="manage_instructors.php" class="btn">Go to Management</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>