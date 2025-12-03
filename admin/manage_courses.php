<?php
session_start();
include '../db_connect.php'; 

// --- Security Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../index.php');
    exit();
}

$error_message = '';
$success_message = '';

// --- Handle Form Submissions ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Add Course
    if (isset($_POST['add_course'])) {
        $course_code = trim($_POST['course_code']);
        $course_name = trim($_POST['course_name']);

        if (empty($course_code) || empty($course_name)) {
            $error_message = 'Please enter both Course Code and Course Name.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name) VALUES (?, ?)");
                $stmt->execute([$course_code, $course_name]);
                $success_message = 'Course added successfully.';
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $error_message = 'This Course Code already exists.';
                } else {
                    $error_message = 'A database error occurred.';
                }
            }
        }
    }
    
    // 2. Delete Course
    if (isset($_POST['delete_course']) && isset($_POST['course_id'])) {
        $course_id = $_POST['course_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
            $stmt->execute([$course_id]);
            $success_message = 'Course deleted successfully.';
        } catch (PDOException $e) {
            $error_message = 'Cannot delete course as there is linked feedback.';
        }
    }
}

// --- Fetch All Courses ---
try {
    $courses_data = $pdo->query("SELECT * FROM courses ORDER BY course_code")->fetchAll();
} catch (PDOException $e) {
    $courses_data = [];
    $error_message = 'Failed to fetch the list of courses from the database.';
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

    .manage-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .manage-header {
        text-align: center;
        margin-bottom: 3rem;
        animation: fadeInDown 0.6s ease-out;
    }

    .manage-header h2 {
        font-size: 2.3rem;
        font-weight: 700;
        color: var(--gray-800);
        margin-bottom: 0.75rem;
    }

    .manage-header .lead {
        font-size: 1.1rem;
        color: var(--gray-600);
        max-width: 700px;
        margin: 0 auto;
    }

    .manage-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--primary), #3b82f6);
        border: none;
        border-radius: 2px;
        width: 100px;
        margin: 1.5rem auto;
        opacity: 0.9;
    }

    .add-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        margin-bottom: 2.5rem;
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }

    .add-header {
        background: var(--primary);
        color: white;
        padding: 1.5rem;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .add-header i {
        margin-right: 0.5rem;
    }

    .add-body {
        padding: 2rem;
    }

    .form-control {
        padding: 0.875rem 1rem;
        border: 2px solid var(--gray-200);
        border-radius: 12px;
        font-size: 1rem;
        transition: var(--transition);
        background: var(--gray-100);
    }

    .form-control:focus {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
        outline: none;
    }

    .btn-add {
        padding: 0.875rem 2rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: var(--transition);
        min-width: 140px;
    }

    .btn-add:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.25);
    }

    .courses-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }

    .courses-header {
        background: #1e293b;
        color: white;
        padding: 1.5rem;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .courses-header i {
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

    .table tbody tr:hover {
        background: rgba(67, 97, 238, 0.05);
    }

    .btn-delete {
        background: var(--danger);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .btn-delete:hover {
        background: #dc2626;
        transform: translateY(-1px);
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: var(--gray-600);
        font-size: 1.1rem;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--warning);
        opacity: 0.6;
        margin-bottom: 1rem;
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
        .manage-header h2 { font-size: 1.9rem; }
        .add-body { padding: 1.5rem; }
        .form-control { font-size: 0.95rem; }
        .btn-add { width: 100%; margin-top: 1rem; }
        .table { font-size: 0.85rem; }
        .table th, .table td { padding: 0.75rem; }
    }
</style>

<div class="manage-container">
    <!-- Header -->
    <div class="manage-header">
        <h2>Manage Courses</h2>
        <p class="lead">Use this panel to perform CRUD operations on the available courses.</p>
        <hr>
    </div>

    <!-- Messages -->
    <?php if ($success_message): ?>
        <div class="alert alert-success text-center mb-4">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert alert-danger text-center mb-4">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <!-- Add Course Card -->
    <div class="add-card">
        <div class="add-header">
            Add New Course
        </div>
        <div class="add-body">
            <form method="POST" action="manage_courses.php">
                <input type="hidden" name="add_course" value="1">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="course_code" class="form-label">Course Code</label>
                        <input type="text" class="form-control" id="course_code" name="course_code" 
                               placeholder="e.g., CIT1303" required>
                    </div>
                    <div class="col-md-5">
                        <label for="course_name" class="form-label">Course Name</label>
                        <input type="text" class="form-control" id="course_name" name="course_name" 
                               placeholder="e.g., Web Development" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-add w-100">
                            Add Course
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Courses List Card -->
    <div class="courses-card">
        <div class="courses-header">
            Existing Courses
        </div>
        <div class="table-responsive">
            <?php if (!empty($courses_data)): ?>
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">#ID</th>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses_data as $course_item): ?>
                            <tr>
                                <td class="text-center fw-bold text-primary">
                                    <?php echo $course_item['course_id']; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($course_item['course_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($course_item['course_name']); ?></td>
                                <td class="text-center">
                                    <form method="POST" action="manage_courses.php" style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this course?\nThis action cannot be undone.');">
                                        <input type="hidden" name="delete_course" value="1">
                                        <input type="hidden" name="course_id" value="<?php echo $course_item['course_id']; ?>">
                                        <button type="submit" class="btn btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div>No courses have been added yet.</div>
                    <p>Use the form above to add your first course.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>