<?php
session_start();

// If host is already logged in, redirect to dashboard
if (isset($_SESSION['host_id'])) {
    header("Location: host/index.php");
    exit;
}

include('includes/header.php');
?>

<link rel="stylesheet" href="/event-registration-management-system/assets/css/main.css">

<div class="container mt-5">

    <div class="text-center mb-5">
        <h1 class="display-4">Welcome to Event Registration & Management System</h1>
        <p class="lead">Create events, share registration links, and track attendees all in one place!</p>
        <a href="auth/register.php" class="btn btn-primary btn-lg me-2">Register as Host</a>
        <a href="auth/login.php" class="btn btn-outline-primary btn-lg">Login</a>
    </div>

    <hr>

    <div class="mt-5">
        <h3 class="mb-4 text-center">How It Works</h3>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5>Create Account</h5>
                        <p>Sign up as a host and gain access to your personalized dashboard.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5>Create Events</h5>
                        <p>Add events, set dates, max participants, and generate a unique registration link.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5>Track Registrations</h5>
                        <p>Monitor total registrants, gender distribution, and manage registration deadlines.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <div class="text-center mt-5">
        <h3>Get Started Today!</h3>
        <p>Sign up now and start creating events in minutes.</p>
        <a href="auth/register.php" class="btn btn-success btn-lg me-2">Register as Host</a>
        <a href="auth/login.php" class="btn btn-outline-success btn-lg">Login</a>
    </div>

</div>

<?php include('includes/footer.php'); ?>
