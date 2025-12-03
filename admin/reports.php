<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

$error_message = '';
$instructor_reports = [];
$course_reports = [];

try {
    $sql_instructors = "
        SELECT 
            i.instructor_name, 
            COUNT(f.feedback_id) AS total_feedback,
            AVG(f.rating) AS average_rating
        FROM instructors i
        LEFT JOIN feedback f ON i.instructor_id = f.instructor_id
        GROUP BY i.instructor_id
        ORDER BY average_rating DESC, total_feedback DESC
    ";
    $instructor_reports = $pdo->query($sql_instructors)->fetchAll();
} catch (PDOException $e) {
    $error_message = 'Failed to generate instructor performance reports.';
}

try {
    $sql_courses = "
        SELECT 
            c.course_code,
            c.course_name, 
            COUNT(f.feedback_id) AS total_feedback,
            AVG(f.rating) AS average_rating
        FROM courses c
        LEFT JOIN feedback f ON c.course_id = f.course_id
        GROUP BY c.course_id
        ORDER BY average_rating DESC, total_feedback DESC
    ";
    $course_reports = $pdo->query($sql_courses)->fetchAll();
} catch (PDOException $e) {
    $error_message = 'Failed to generate course performance reports.';
}

include '../includes/header.php'; 
?>

<style>
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --gray-100: #f8fafc;
        --gray-200: #e2e8f0;
        --gray-600: #475569;
        --gray-800: #1e293b;
        --shadow: 0 10px 25px rgba(0,0,0,0.08);
        --radius: 16px;
        --transition: all 0.3s ease;
    }

    .reports-container {
        max-width: 1100px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .reports-header {
        text-align: center;
        margin-bottom: 3rem;
        animation: fadeInDown 0.6s ease-out;
    }

    .reports-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.75rem;
    }

    .reports-header .lead {
        font-size: 1.15rem;
        color: var(--gray-600);
        max-width: 800px;
        margin: 0 auto;
    }

    .reports-header hr {
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--success));
        border: none;
        border-radius: 3px;
        width: 120px;
        margin: 1.5rem auto;
        opacity: 0.9;
    }

    .stats-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-box {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        text-align: center;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease-out both;
        animation-delay: calc(0.1s * var(--i));
    }

    .stat-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .stat-box .icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        opacity: 0.2;
    }

    .stat-box h4 {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0.5rem 0;
        color: var(--primary);
    }

    .stat-box p {
        color: var(--gray-600);
        font-weight: 500;
        margin: 0;
    }

    .report-section {
        margin-bottom: 3rem;
        animation: fadeInUp 0.6s ease-out;
    }

    .report-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: var(--transition);
    }

    .report-card:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .report-header {
        padding: 1.5rem;
        color: white;
        font-weight: 600;
        font-size: 1.3rem;
        position: relative;
        overflow: hidden;
    }

    .report-header::before {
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

    .report-card:hover .report-header::before {
        transform: rotate(25deg) scale(1.1);
    }

    .report-header i {
        margin-right: 0.5rem;
    }

    .table {
        margin: 0;
        font-size: 0.95rem;
    }

    .table th {
        background: var(--gray-100);
        font-weight: 600;
        color: var(--gray-800);
        border: none;
        padding: 1rem;
    }

    .table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: var(--gray-200);
    }

    .badge {
        padding: 0.5rem 1rem;
        font-weight: 600;
        border-radius: 50px;
    }

    .badge-na {
        background: #e2e8f0;
        color: #475569;
    }

    .status-note {
        font-size: 0.85rem;
        color: var(--gray-600);
        font-style: italic;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--gray-600);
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
        .reports-header h2 { font-size: 2rem; }
        .stats-summary { grid-template-columns: 1fr; }
        .stat-box h4 { font-size: 1.8rem; }
        .table { font-size: 0.85rem; }
        .table th, .table td { padding: 0.75rem; }
    }
</style>

<div class="reports-container">
    <!-- Header -->
    <div class="reports-header">
        <h2>Feedback Analysis & Reports</h2>
        <p class="lead">Comprehensive statistical reports on instructor and course performance.</p>
        <hr>
    </div>

    <!-- Error -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger text-center mb-4">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Summary Stats -->
    <div class="stats-summary">
        <div class="stat-box" style="--i: 1;">
            <div class="icon"><i class="fas fa-users"></i></div>
            <h4><?php echo count($instructor_reports); ?></h4>
            <p>Total Instructors</p>
        </div>
        <div class="stat-box" style="--i: 2;">
            <div class="icon"><i class="fas fa-book"></i></div>
            <h4><?php echo count($course_reports); ?></h4>
            <p>Total Courses</p>
        </div>
        <div class="stat-box" style="--i: 3;">
            <div class="icon"><i class="fas fa-comments"></i></div>
            <h4><?php echo array_sum(array_column($instructor_reports, 'total_feedback')); ?></h4>
            <p>Total Feedback</p>
        </div>
    </div>

    <!-- Instructor Report -->
    <div class="report-section">
        <div class="report-card">
            <div class="report-header" style="background: linear-gradient(135deg, #1e293b, #334155);">
                Instructor Performance Averages
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Instructor Name</th>
                            <th class="text-center">Feedback Count</th>
                            <th class="text-center">Average Rating</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructor_reports as $i => $report): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($report['instructor_name']); ?></strong></td>
                                <td class="text-center"><?php echo $report['total_feedback']; ?></td>
                                <td class="text-center">
                                    <?php 
                                        $avg = $report['total_feedback'] > 0 ? number_format($report['average_rating'], 2) : 'N/A';
                                        $badge = $report['total_feedback'] == 0 ? 'badge-na' : 
                                            ($avg >= 4.0 ? 'bg-success' : ($avg >= 3.0 ? 'bg-warning' : 'bg-danger'));
                                    ?>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo $avg; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($report['total_feedback'] == 0): ?>
                                        <span class="status-note">No feedback yet</span>
                                    <?php else: ?>
                                        <span class="text-success">Active</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Course Report -->
    <div class="report-section">
        <div class="report-card">
            <div class="report-header" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                Course Performance Averages
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th class="text-center">Feedback Count</th>
                            <th class="text-center">Average Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($course_reports as $report): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($report['course_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($report['course_name']); ?></td>
                                <td class="text-center"><?php echo $report['total_feedback']; ?></td>
                                <td class="text-center">
                                    <?php 
                                        $avg = $report['total_feedback'] > 0 ? number_format($report['average_rating'], 2) : 'N/A';
                                        $badge = $report['total_feedback'] == 0 ? 'badge-na' : 
                                            ($avg >= 4.0 ? 'bg-success' : ($avg >= 3.0 ? 'bg-warning' : 'bg-danger'));
                                    ?>
                                    <span class="badge <?php echo $badge; ?>">
                                        <?php echo $avg; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($course_reports)): ?>
                            <tr>
                                <td colspan="4" class="empty-state">
                                    No courses or feedback available for reporting.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>