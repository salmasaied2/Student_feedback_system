<?php
// Start the session (required for security functions)
session_start();
include 'db_connect.php'; 

// Redirect if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: student/dashboard.php');
    exit();
}

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_user'])) {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password']; 
    $confirm_password = $_POST['confirm_password']; 
    $user_role = 'student';

    if (empty($full_name) || empty($username) || empty($password) || empty($confirm_password)) {
        $error_message = 'Please fill in all required fields.';
    }
    elseif ($password !== $confirm_password) {
        $error_message = 'Password and confirmation do not match.';
    } 
    else {
        try {
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $check_stmt->execute([$username]);
            if ($check_stmt->fetchColumn() > 0) {
                $error_message = 'This username is already taken. Please choose another.';
            } else {
                $hashed_password = password_hash($password,PASSWORD_BCRYPT, ['cost' => 12]); // Warning: In real app, use password_hash()
                $insert_stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, user_role) VALUES (?, ?, ?, ?)");
                $insert_stmt->execute([$username, $hashed_password, $full_name, $user_role]);
                $success_message = 'Registration successful! You can now log in.';
            }
        } catch (PDOException $e) {
            $error_message = 'An error occurred during registration: Database error.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
            margin: 0;
        }

        .register-container {
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
            padding: 0 15px;
        }

        .register-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }

        .register-header {
            background: var(--primary);
            color: white;
            padding: 2rem 1.5rem;
            text-align: center;
            position: relative;
        }

        .register-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(30deg);
        }

        .register-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.75rem;
            position: relative;
            z-index: 1;
        }

        .register-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .register-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-800);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--gray-100);
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
        }

        .btn-register {
            width: 100%;
            padding: 0.875rem;
            background: var(--success);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 0.75rem;
        }

        .btn-register:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-back {
            display: block;
            text-align: center;
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-back:hover {
            color: var(--primary);
        }

        .alert {
            padding: 0.875rem 1rem;
            border-radius: var(--radius);
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
            border: none;
            box-shadow: var(--shadow-sm);
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: #fee2e2;
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
            z-index: 1;
        }

        .input-icon .form-control {
            padding-left: 2.8rem;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            .register-header { padding: 1.5rem 1rem; }
            .register-header h3 { font-size: 1.5rem; }
            .register-body { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h3>Student Registration</h3>
            <p>Create your account to get started</p>
        </div>

        <div class="register-body">
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <strong>Success!</strong> <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <input type="hidden" name="register_user" value="1">

                <div class="form-group input-icon">
                    <label for="full_name" class="form-label">Full Name</label>
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           placeholder="Enter your full name" required autocomplete="name">
                </div>

                <div class="form-group input-icon">
                    <label for="username" class="form-label">Username</label>
                    <i class="fas fa-at"></i>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Choose a username" required autocomplete="username">
                </div>

                <div class="form-group input-icon">
                    <label for="password" class="form-label">Password</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Create a password" required autocomplete="new-password">
                </div>

                <div class="form-group input-icon">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder="Confirm your password" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn-register">
                    Register Now
                </button>

                <a href="index.php" class="btn-back">
                    Back to Login
                </a>
            </form>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>