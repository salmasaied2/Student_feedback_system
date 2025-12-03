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
    
    // 1. Add Instructor
    if (isset($_POST['add_instructor'])) {
        $instructor_name = trim($_POST['instructor_name']);

        if (empty($instructor_name)) {
            $error_message = 'Please enter the Instructor Name.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO instructors (instructor_name) VALUES (?)");
                $stmt->execute([$instructor_name]);
                $success_message = 'Instructor added successfully.';
            } catch (PDOException $e) {
                $error_message = 'An error occurred during addition to the database.';
            }
        }
    }
    
    // 2. Delete Instructor
    if (isset($_POST['delete_instructor']) && isset($_POST['instructor_id'])) {
        $instructor_id = $_POST['instructor_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM instructors WHERE instructor_id = ?");
            $stmt->execute([$instructor_id]);
            $success_message = 'Instructor deleted successfully.';
        } catch (PDOException $e) {
            $error_message = 'Cannot delete instructor as there is linked feedback.';
        }
    }
}

// --- Fetch All Instructors ---
try {
    $instructors_data = $pdo->query("SELECT * FROM instructors ORDER BY instructor_name")->fetchAll();
} catch (PDOException $e) {
    $instructors_data = [];
    $error_message = 'Failed to fetch the list of instructors from the database.';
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
        background: linear-gradient(90deg, var(--success), #34d399);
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
        background: var(--success);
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
        border-color: var(--success);
        background: white;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        outline: none;
    }

    .btn-add {
        padding: 0.875rem 2rem;
        background: var(--success);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: var(--transition);
        min-width: 140px;
    }

    .btn-add:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
    }

    .instructors-card {
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }

    .instructors-header {
        background: #1e293b;
        color: white;
        padding: 1.5rem;
        font-weight: 600;
        font-size: 1.3rem;
    }

    .instructors-header i {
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
        background: rgba(16, 185, 129, 0.05);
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
        <h2>Manage Instructors</h2>
        <p class="lead">Use this panel to perform CRUD operations on instructor data.</p>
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

    <!-- Add Instructor Card -->
    <div class="add-card">
        <div class="add-header">
            Add New Instructor
        </div>
        <div class="add-body">
            <form method="POST" action="manage_instructors.php">
                <input type="hidden" name="add_instructor" value="1">
                <div class="row g-3 justify-content-center">
                    <div class="col-md-9">
                        <label for="instructor_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="instructor_name" name="instructor_name" 
                               placeholder="e.g., Dr. Ahmed Mohamed" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-add w-100">
                            Add Instructor
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Instructors List Card -->
    <div class="instructors-card">
        <div class="instructors-header">
            Existing Instructors
        </div>
        <div class="table-responsive">
            <?php if (!empty($instructors_data)): ?>
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">#ID</th>
                            <th>Instructor Name</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructors_data as $instructor_item): ?>
                            <tr>
                                <td class="text-center fw-bold text-success">
                                    <?php echo $instructor_item['instructor_id']; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($instructor_item['instructor_name']); ?></strong></td>
                                <td class="text-center">
                                    <form method="POST" action="manage_instructors.php" style="display:inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this instructor?\nThis action cannot be undone.');">
                                        <input type="hidden" name="delete_instructor" value="1">
                                        <input type="hidden" name="instructor_id" value="<?php echo $instructor_item['instructor_id']; ?>">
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
                    <div>No instructors have been added yet.</div>
                    <p>Use the form above to add your first instructor.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>