<?php
include('../includes/header.php');
?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/auth.css">

<div class="container auth-container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="text-center mb-4">Event Registration</h4>

                    <p class="text-center text-muted">
                        Register for <strong>Tech Conference 2026</strong>
                    </p>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-control" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Expectations</label>
                            <textarea class="form-control" rows="3" placeholder="What do you hope to gain?" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>
                    </form>

                    <p class="text-center mt-3">
                        <a href="../index.php">Back to Home</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
