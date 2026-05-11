<?php
session_start();

// Include database configuration
require 'config.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get data from the login form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute SQL statement
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Check if the user exists
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($stored_password);
        $stmt->fetch();

        // Directly compare the input password with the stored plain text password
        if ($password === $stored_password) {
            // Set session variables to indicate the user is logged in
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_dashboard.php"); // Redirect to admin dashboard
            exit();
        } else {
            // Set an error message
            $login_error = "Invalid username or password";
        }
    } else {
        // Set an error message if user does not exist
        $login_error = "Invalid username or password";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #0d0d0d;
            color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #1a1a1a;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }
        .form-label {
            color: #ccc;
        }
        .btn-primary {
            background: #4a90e2;
            border: none;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }
        .btn-primary:hover {
            background: #357abd;
        }
        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mt-5">Admin Login</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <?php
            // Display error message if login fails
            if (isset($login_error)) {
                echo "<div class='alert alert-danger'>" . $login_error . "</div>";
            }
            ?>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>
