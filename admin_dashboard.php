<?php
session_start();

// Define session timeout period (in seconds)
$session_timeout = 1800; // 30 minutes

// Check if the session is still valid
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Check for session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout) {
        // Session has expired
        $_SESSION['admin_logged_in'] = false;
        header("Location: admin_login.php");
        exit();
    }
    // Update last activity time
    $_SESSION['last_activity'] = time();
} else {
    // Session not valid
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1532072143580-d9f6b0c6a1e7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }

        .container-fluid {
            background: rgba(0, 0, 0, 0.6); /* Semi-transparent background for better readability */
            border-radius: 10px;
            margin-top: 20px;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
        }

        .sidebar {
            background: rgba(0, 0, 0, 0.8); /* Darker sidebar */
            color: #fff;
            border-right: 2px solid #444;
            animation: slideIn 0.5s ease-in-out;
        }

        .sidebar .nav-link {
            color: #ddd;
            transition: background 0.3s ease;
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .card {
            background: rgba(0, 0, 0, 0.7); /* Dark card background */
            border: none;
            border-radius: 10px;
            color: #fff;
            margin: 10px 0;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.7);
        }

        .card-body {
            padding: 20px;
        }

        .btn-primary {
            background: #f39c12; /* Bright color for buttons */
            border: none;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            background: #e67e22;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        h2 {
            color: #fff;
            animation: fadeIn 1s ease-in-out;
        }

        /* Keyframe animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php?click=admin_dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?click=manage_portfolio">Manage Portfolio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?click=manage_gallery">Manage Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?click=experience_skills">Manage Experience and Skills</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?click=message">View Messages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?click=admin_logout">Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <h2 class="mt-3">Admin Dashboard</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Manage Portfolio</h5>
                                <a href="index.php?click=manage_portfolio" class="btn btn-primary">Go</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Manage Gallery</h5>
                                <a href="index.php?click=manage_gallery" class="btn btn-primary">Go</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Manage Experience and Skills</h5>
                                <a href="index.php?click=manage_experience" class="btn btn-primary">Go</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">View Messages</h5>
                                <a href="index.php?click=message" class="btn btn-primary">Go</a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
