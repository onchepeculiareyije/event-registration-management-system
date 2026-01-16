<?php
session_start();
include('../config/database.php');

// Redirect already logged-in host
if (isset($_SESSION['host_id'])) {
    header("Location: ../host/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Both email and password are required.";
    } else {
        // Fetch host by email
        $stmt = $pdo->prepare("SELECT * FROM hosts WHERE email = ?");
        $stmt->execute([$email]);
        $host = $stmt->fetch();

        if ($host && password_verify($password, $host['password'])) {
            // Login success: set session
            $_SESSION['host_id'] = $host['id'];
            $_SESSION['host_name'] = $host['name'];
            header("Location: ../host/index.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<?php include('../includes/header.php'); ?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/auth.css">

<div class="container auth-container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="text-center mb-4">Host Login</h4>

                    <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <p class="text-center mt-3">
                        Don't have an account? <a href="register.php">Register here</a>
                    </p>
                    <p class="text-center">
                        <a href="../index.php">Back to Home</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
