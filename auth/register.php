<?php
include('../config/database.php');

// Initialize variables
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$name || !$email || !$password_raw || !$confirm_password) {
        $error = "All fields are required.";
    } elseif ($password_raw !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash password
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        // Check if email exists
        $stmt = $pdo->prepare("SELECT * FROM hosts WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = "Email already exists.";
        } else {
            // Insert host
            $stmt = $pdo->prepare("INSERT INTO hosts (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $password]);
            $success = "Account created successfully! You can now <a href='login.php'>login</a>.";
        }
    }
}
?>

<?php include('../includes/header.php'); ?>

<div class="container auth-container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="text-center mb-4">Host Registration</h4>

                    <?php if($error) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
                    <?php if($success) echo '<div class="alert alert-success">'.$success.'</div>'; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </form>

                    <p class="text-center mt-3">
                        Already have an account? <a href="login.php">Login</a>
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
