<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../index.php');
    }
    exit();
}

$student_name = htmlspecialchars($_SESSION['full_name']);

try {
    $feedback_count_stmt = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE student_id = ?");
    $feedback_count_stmt->execute([$_SESSION['user_id']]);
    $submitted_feedback_count = $feedback_count_stmt->fetchColumn();
} catch (PDOException $e) {
    $submitted_feedback_count = 'Error loading count.';
}

include '../includes/header.php'; 
?>

<style>
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --success: #10b981;
        --danger: #ef4444;
        --gray-100: #f8fafc;
        --gray-200: #e2e8f0;
        --gray-600: #475569;
        --gray-800: #1e293b;
        --shadow: 0 10px 25px rgba(0,0,0,0.08);
        --radius: 16px;
        --transition: all 0.3s ease;
    }

    .dashboard-header {
        text-align: center;
        margin: 2rem 0 3rem;
        animation: fadeInDown 0.6s ease-out;
    }

    .dashboard-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.5rem;
    }

    .dashboard-header .lead {
        font-size: 1.1rem;
        color: var(--gray-600);
        max-width: 600px;
        margin: 0 auto;
    }

    .dashboard-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--success));
        border: none;
        border-radius: 2px;
        width: 120px;
        margin: 1.5rem auto;
        opacity: 0.8;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .dash-card {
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

    .dash-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--card-color);
        transition: var(--transition);
    }

    .dash-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .dash-card:hover::before {
        width: 100%;
        opacity: 0.1;
    }

    .dash-card h5 {
        font-size: 1.4rem;
        font-weight: 600;
        margin: 1rem 0 0.75rem;
        color: var(--card-color);
    }

    .dash-card p {
        color: var(--gray-600);
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
    }

    .dash-card .count {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--card-color);
        margin: 0.5rem 0;
    }

    .dash-card .btn {
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 12px;
        transition: var(--transition);
        min-width: 180px;
    }

    .dash-card .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card-submit {
        --card-color: var(--success);
    }

    .card-submit .btn {
        background: var(--success);
        color: white;
        border: none;
    }

    .card-submit .btn:hover {
        background: #059669;
    }

    .card-view {
        --card-color: var(--primary);
    }

    .card-view .btn {
        background: var(--primary);
        color: white;
        border: none;
    }

    .card-view .btn:hover {
        background: var(--primary-dark);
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
        .dashboard-header h1 { font-size: 2rem; }
        .dashboard-cards { grid-template-columns: 1fr; padding: 0 1.5rem; }
        .dash-card { padding: 1.5rem; }
    }
</style>

<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="dashboard-header">
        <h1>Welcome, <?php echo $student_name; ?></h1>
        <p class="lead">Submit your feedback on courses and instructors, or review your previous submissions.</p>
        <hr>
    </div>

    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <!-- Submit Feedback Card -->
        <div class="dash-card card-submit" style="--i: 1;">
            <i class="fas fa-paper-plane" style="font-size: 3rem; color: var(--success); opacity: 0.2;"></i>
            <h5>Submit New Feedback</h5>
            <p>Provide your evaluation for a course and instructor.</p>
            <a href="submit_feedback.php" class="btn">Submit Feedback</a>
        </div>

        <!-- View Submissions Card -->
        <div class="dash-card card-view" style="--i: 2;">
            <i class="fas fa-list-check" style="font-size: 3rem; color: var(--primary); opacity: 0.2;"></i>
            <h5>My Submissions</h5>
            <p>You have submitted <strong class="count"><?php echo $submitted_feedback_count; ?></strong> review<?php echo $submitted_feedback_count == 1 ? '' : 's'; ?>.</p>
            <a href="view_feedback.php" class="btn">Review Submissions</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>