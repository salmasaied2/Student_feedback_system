<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header('Location: ../index.php');
    exit();
}

$error_message = '';
$success_message = '';

try {
    $courses_stmt = $pdo->query("SELECT course_id, course_name, course_code FROM courses ORDER BY course_code");
    $courses_list = $courses_stmt->fetchAll();

    $instructors_stmt = $pdo->query("SELECT instructor_id, instructor_name FROM instructors ORDER BY instructor_name");
    $instructors_list = $instructors_stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = 'Failed to load course or instructor data.';
    $courses_list = [];
    $instructors_list = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {
    $course_id = (int)$_POST['course_id'];
    $instructor_id = (int)$_POST['instructor_id'];
    $rating = (int)$_POST['rating'];
    $comment_text = trim($_POST['commet_text']);
    $student_id = $_SESSION['user_id'];

    if ($course_id <= 0 || $instructor_id <= 0 || $rating < 1 || $rating > 5) {
        $error_message = 'Please select the Course, Instructor, and Rating.';
    } else {
        try {
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE student_id = ? AND course_id = ? AND instructor_id = ?");
            $check_stmt->execute([$student_id, $course_id, $instructor_id]);
            
            if ($check_stmt->fetchColumn() > 0) {
                 $error_message = 'You have already submitted feedback for this Course and Instructor.';
            } else {
                $insert_stmt = $pdo->prepare("INSERT INTO feedback (student_id, course_id, instructor_id, rating, commet_text) VALUES (?, ?, ?, ?, ?)");
                $insert_stmt->execute([$student_id, $course_id, $instructor_id, $rating, $comment_text]);
                
                $success_message = 'Feedback submitted successfully! Thank you.';
                $comment_text = '';
            }
        } catch (PDOException $e) {
             $error_message = 'An error occurred while saving the feedback to the database.';
        }
    }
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

    .feedback-container {
        max-width: 700px;
        margin: 2rem auto;
        padding: 0 1rem;
        animation: fadeInUp 0.6s ease-out;
    }

    .feedback-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .feedback-header h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.75rem;
    }

    .feedback-header .lead {
        font-size: 1.1rem;
        color: var(--gray-600);
        max-width: 600px;
        margin: 0 auto;
    }

    .feedback-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--success), #34d399);
        border: none;
        border-radius: 2px;
        width: 100px;
        margin: 1.5rem auto;
        opacity: 0.9;
    }

    .feedback-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .feedback-card-header {
        background: var(--success);
        color: white;
        padding: 1.5rem;
        text-align: center;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .feedback-card-header i {
        margin-right: 0.5rem;
    }

    .feedback-body {
        padding: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0.75rem;
        display: block;
        font-size: 1rem;
    }

    .form-select,
    .form-control {
        padding: 0.875rem 1rem;
        border: 2px solid var(--gray-200);
        border-radius: 12px;
        font-size: 1rem;
        transition: var(--transition);
        background: var(--gray-100);
        box-shadow: none;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: var(--success);
        background: white;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        outline: none;
    }

    .form-select option {
        padding: 0.5rem;
    }

    .rating-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%234365ee' viewBox='0 0 16 16'%3E%3Cpath d='M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
    }

    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: var(--success);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        margin-top: 1rem;
    }

    .btn-submit:hover {
        background: #059669;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.25);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 5px solid var(--success);
    }

    .alert-danger {
        background: #fee2e2;
        color: var(--danger);
        border-left: 5px solid var(--danger);
    }

    .alert i {
        margin-right: 0.5rem;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .feedback-header h2 { font-size: 1.8rem; }
        .feedback-body { padding: 1.5rem; }
        .btn-submit { font-size: 1.1rem; }
    }
</style>

<div class="feedback-container">
    <!-- Header -->
    <div class="feedback-header">
        <h2>Submit New Feedback</h2>
        <p class="lead">Please select the course and instructor, then provide your rating and comments.</p>
        <hr>
    </div>

    <!-- Messages -->
    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Feedback Form Card -->
    <div class="feedback-card">
        <div class="feedback-card-header">
            Evaluation Form
        </div>
        <div class="feedback-body">
            <form method="POST" action="submit_feedback.php">
                <input type="hidden" name="submit_feedback" value="1">

                <!-- Course Selection -->
                <div class="form-group">
                    <label for="course_id" class="form-label">Course Selection</label>
                    <select class="form-select" id="course_id" name="course_id" required>
                        <option value="">-- Select Course --</option>
                        <?php foreach ($courses_list as $course_item): ?>
                            <option value="<?php echo $course_item['course_id']; ?>">
                                <?php echo htmlspecialchars($course_item['course_code'] . ' - ' . $course_item['course_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Instructor Selection -->
                <div class="form-group">
                    <label for="instructor_id" class="form-label">Instructor Selection</label>
                    <select class="form-select" id="instructor_id" name="instructor_id" required>
                        <option value="">-- Select Instructor --</option>
                        <?php foreach ($instructors_list as $instructor_item): ?>
                            <option value="<?php echo $instructor_item['instructor_id']; ?>">
                                <?php echo htmlspecialchars($instructor_item['instructor_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Rating -->
                <div class="form-group">
                    <label for="rating" class="form-label">Rating (1 to 5)</label>
                    <select class="form-select rating-select" id="rating" name="rating" required>
                        <option value="">-- Select Rating --</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> Stars</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Comments -->
                <div class="form-group">
                    <label for="comment_text" class="form-label">Comments (Optional)</label>
                    <textarea 
                        class="form-control" 
                        id="comment_text" 
                        name="commet_text" 
                        rows="5" 
                        placeholder="Enter any specific comments about the course or instructor..."
                    ><?php echo isset($comment_text) ? htmlspecialchars($comment_text) : ''; ?></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    Submit Evaluation
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>