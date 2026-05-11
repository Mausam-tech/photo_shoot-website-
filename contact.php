<?php
require 'config.php';  // Include your database connection

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_email = $_POST['user_email'];
    $message = $_POST['message'];

    // Simple validation
    if (empty($user_email) || empty($message)) {
        $error_message = "Both your email and message are required.";
    } else {
        // Insert message into the database
        $sql = "INSERT INTO contact_form (email, message) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $user_email, $message);

        if ($stmt->execute()) {
            $success_message = "Thank you for your message! We will contact you soon.";
        }
         else {
            $error_message = "There was an issue submitting your message. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://media.istockphoto.com/id/1472547567/photo/smile-cheerful-glad-indian-guy-in-casual-t-shirt-taking-photo-of-you-holding-instant-photo.jpg?s=612x612&w=0&k=20&c=9rpEdQEQrVsQR3zWaR1vHzx9ZK3EW5YF9aKqv5MtMHs=') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        .contact-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: 50px auto;
            position: relative;
            z-index: 1;
        }
        .contact-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .btn-submit {
            background-color: #007bff;
            color: white;
            border-radius: 50px;
        }
        .btn-submit:hover {
            background-color: #0056b3;
        }
        .form-message {
            margin-top: 20px;
        }
        .fake-contact-info {
            margin-top: 20px;
            text-align: center;
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
        }
        .fake-contact-info p {
            margin: 5px 0;
        }
        /* Optional: Add a photo frame effect */
        .contact-container::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border: 10px solid #fff;
            border-radius: 15px;
            z-index: -1;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>

<div class="contact-container">
    <h2 class="contact-header">Contact Us</h2>

    <!-- Display fake contact information -->
    <div class="fake-contact-info">
        <h4>Contact Information</h4>
        <p>Phone 1: +977-9812345678</p>
        <p>Phone 2: +977-9807654321</p>
        <p>Email: info@cherishot.com</p>
    </div>

    <!-- Display success or error message -->
    <?php if ($error_message): ?>
        <div class="alert alert-danger form-message">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <div class="alert alert-success form-message">
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <!-- Contact Form -->
    <h4 class="contact-header">Any message, leave here, we will contact you soon.</h4>
    <form method="POST" action="#">
        <div class="form-group">
            <label for="user_email">Your Email</label>
            <input type="email" class="form-control" id="user_email" name="user_email" required>
        </div>
        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-submit btn-block">Submit</button>
    </form>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
