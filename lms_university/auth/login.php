<?php
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$error = '';

if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT id, username, email, password, first_name, last_name, role FROM users WHERE username = ? OR email = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$username, $username]);

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    header('Location: ../admin/dashboard.php');
                    break;
                case 'instructor':
                    header('Location: ../instructor/dashboard.php');
                    break;
                case 'student':
                    header('Location: ../student/dashboard.php');
                    break;
            }
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../assets/images/Understanding LMS.jpg">
    <title>Login - University LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #f6d365 0%, #fda085 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            display: flex;
            flex-direction: row;
            background: #fff;
            border-radius: 2rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        .login-illustration {
            background: linear-gradient(120deg, #f6d365 0%, #fda085 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1 1 0%;
            min-width: 320px;
            padding: 2rem;
        }
        .login-illustration img {
            width: 90%;
            max-width: 320px;
        }
        .login-form-section {
            flex: 1 1 0%;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-title {
            font-weight: 700;
            font-size: 2.2rem;
            color: #fda085;
            margin-bottom: 0.5rem;
        }
        .login-subtitle {
            color: #888;
            margin-bottom: 2rem;
        }
        .form-label {
            font-weight: 600;
        }
        .form-control {
            border-radius: 1.5rem;
            padding: 0.75rem 1.25rem;
            border: 2px solid #f6d365;
        }
        .form-control:focus {
            border-color: #fda085;
            box-shadow: 0 0 0 0.2rem rgba(253, 160, 133, 0.15);
        }
        .btn-login {
            background: linear-gradient(90deg, #f6d365 0%, #fda085 100%);
            border: none;
            border-radius: 2rem;
            padding: 0.75rem 0;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #fda085 0%, #f6d365 100%);
        }
        .demo-accounts {
            background: #f6d36522;
            border-radius: 1rem;
            padding: 1rem;
            margin-top: 2rem;
            font-size: 0.95rem;
        }
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                max-width: 95vw;
            }
            .login-illustration {
                min-width: 0;
                padding: 1.5rem 1rem 0.5rem 1rem;
            }
            .login-form-section {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-illustration">
            <img src="../assets/images/Understanding LMS.jpg" alt="LMS Illustration" style="width:100%; max-width:340px; height:auto; object-fit:cover; border-radius:1.5rem; box-shadow:0 4px 16px rgba(253,160,133,0.15);" />
        </div>
        <div class="login-form-section">
            <div class="text-center mb-4">
                <i class="fas fa-graduation-cap fa-3x mb-2" style="color:#fda085;"></i>
                <div class="login-title">University LMS</div>
                <div class="login-subtitle">Learning Management System</div>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username or Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>
            </form>
            
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>