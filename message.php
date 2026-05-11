<?php
// Include your config.php file to connect to the database
require 'config.php';

// Fetch messages from the database
$sql = "SELECT * FROM contact_form ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - View Messages</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1c1c1c;
            color: #f0f0f0;
            background-image: url('https://cdn.pixabay.com/photo/2017/03/21/22/15/camera-2161352_1280.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .container {
            margin-top: 50px;
            background-color: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }
        .table {
            background-color: #2e2e2e;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .table th, .table td {
            text-align: center;
            color: #f0f0f0;
            position: relative;
        }
        .table th {
            background-color: #333;
            border-bottom: 2px solid #444;
            text-shadow: 0 0 10px #0ff, 0 0 20px #0ff;
        }
        .table td {
            background-color: #444;
            opacity: 0; /* Start hidden for animation */
            animation: fadeIn 0.5s forwards; /* Fade-in animation */
        }
        @keyframes fadeIn {
            from {
                transform: translateX(-50%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .table-hover tbody tr:hover {
            background-color: #555;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            color: #f0f0f0;
            text-shadow: 0 0 20px #0ff, 0 0 30px #0ff;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert-info {
            background-color: #333;
            color: #fff;
        }
        /* Photo frame border for container */
        .container::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border: 10px solid #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="header">Messages from Contact Form</h2>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date Submitted</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No messages found.
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    // Apply animations to table rows
    $(document).ready(function() {
        $('.table tbody tr').each(function(index) {
            // Apply animation delay for each row
            $(this).delay(100 * index).queue(function(next) {
                $(this).css('opacity', 1);
                next();
            });
        });
    });
</script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
