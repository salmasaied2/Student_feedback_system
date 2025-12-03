<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header('Location: ../index.php');
    exit();
}

$error_message = '';
$feedback_list = [];
$student_id = $_SESSION['user_id'];

try {
    $sql = "SELECT 
                f.feedback_id, 
                f.rating, 
                f.commet_text, 
                f.submission_date,
                c.course_code,
                c.course_name,
                i.instructor_name
            FROM 
                feedback f
            JOIN 
                courses c ON f.course_id = c.course_id
            JOIN 
                instructors i ON f.instructor_id = i.instructor_id
            WHERE 
                f.student_id = ?
            ORDER BY 
                f.submission_date DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id]);
    $feedback_list = $stmt->fetchAll();

} catch (PDOException $e) {
    $error_message = 'Failed to retrieve submitted feedback from the database.';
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

    .view-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .view-header {
        text-align: center;
        margin-bottom: 2.5rem;
        animation: fadeInDown 0.6s ease-out;
    }

    .view-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.75rem;
    }

    .view-header .lead {
        font-size: 1.1rem;
        color: var(--gray-600);
        max-width: 700px;
        margin: 0 auto;
    }

    .view-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--primary), #3b82f6);
        border: none;
        border-radius: 2px;
        width: 100px;
        margin: 1.5rem auto;
        opacity: 0.9;
    }

    .total-submissions {
        text-align: center;
        font-size: 1.2rem;
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 2rem;
        animation: fadeInUp 0.6s ease-out;
    }

    .total-submissions strong {
        font-size: 1.5rem;
        color: var(--primary-dark);
    }

    .feedback-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease-out both;
        animation-delay: calc(0.1s * var(--i));
    }

    .feedback-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .feedback-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--primary);
        transition: var(--transition);
    }

    .feedback-card:hover::before {
        width: 100%;
        opacity: 0.08;
    }

    .card-header {
        background: var(--gray-100);
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--gray-200);
        font-size: 0.95rem;
        position: relative;
    }

    .course-info {
        font-weight: 600;
        color: var(--primary);
    }

    .course-info i {
        color: var(--primary-dark);
    }

    .submission-date {
        color: var(--gray-600);
        font-size: 0.9rem;
    }

    .submission-date i {
        color: var(--gray-500);
    }

    .card-body {
        padding: 1.75rem;
        position: relative;
    }

    .instructor-name {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
    }

    .instructor-name i {
        color: var(--success);
    }

    .rating-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .rating-5 { background: #d1fae5; color: #065f46; }
    .rating-4 { background: #dbeafe; color: #1d4ed8; }
    .rating-3 { background: #fef3c7; color: #92400e; }
    .rating-2 { background: #fee2e2; color: #991b1b; }
    .rating-1 { background: #fee2e2; color: #991b1b; }

    .comments-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px dashed var(--gray-200);
    }

    .comments-section strong {
        color: var(--gray-700);
        font-size: 1rem;
    }

    .comments-section i {
        color: var(--primary);
    }

    .no-comment {
        color: var(--gray-500);
        font-style: italic;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        margin: 3rem auto;
        max-width: 600px;
        animation: fadeInUp 0.6s ease-out;
    }

    .empty-state i {
        font-size: 3.5rem;
        color: var(--warning);
        margin-bottom: 1rem;
        opacity: 0.7;
    }

    .empty-state p {
        font-size: 1.1rem;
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
        .view-header h2 { font-size: 1.8rem; }
        .card-header { flex-direction: column; text-align: center; gap: 0.5rem; }
        .course-info, .submission-date { font-size: 0.9rem; }
        .instructor-name { font-size: 1.2rem; }
        .feedback-card { margin-bottom: 1.25rem; }
    }
</style>

<div class="view-container">
    <!-- Header -->
    <div class="view-header">
        <h2>My Previous Submissions</h2>
        <p class="lead">Review the evaluations you have submitted for courses and instructors.</p>
        <hr>
    </div>

    <!-- Error Message -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger text-center">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Feedback List -->
    <?php if (!empty($feedback_list)): ?>
        <div class="total-submissions">
            Total Submissions: <strong><?php echo count($feedback_list); ?></strong>
        </div>

        <?php foreach ($feedback_list as $index => $feedback_item): ?>
            <div class="feedback-card" style="--i: <?php echo $index + 1; ?>;">
                <div class="card-header">
                    <div class="course-info">
                        Course: <?php echo htmlspecialchars($feedback_item['course_code'] . ' - ' . $feedback_item['course_name']); ?>
                    </div>
                    <div class="submission-date">
                        Submitted on: <?php echo date('M d, Y \a\t h:i A', strtotime($feedback_item['submission_date'])); ?>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="instructor-name">
                        Instructor: <?php echo htmlspecialchars($feedback_item['instructor_name']); ?>
                    </h3>

                    <div>
                        <strong>Rating:</strong>
                        <span class="rating-badge rating-<?php echo $feedback_item['rating']; ?>">
                            <?php echo $feedback_item['rating']; ?> Stars
                        </span>
                    </div>

                    <div class="comments-section">
                        <strong>Comments:</strong>
                        <p class="mt-2">
                            <?php echo !empty($feedback_item['commet_text']) 
                                ? nl2br(htmlspecialchars($feedback_item['commet_text'])) 
                                : '<span class="no-comment">No comment provided.</span>'; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="empty-state">
            <div>You have not submitted any feedback yet.</div>
            <p>Please submit a new evaluation to see it here.</p>
            <a href="submit_feedback.php" class="btn btn-primary mt-3">
                Submit Feedback
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>