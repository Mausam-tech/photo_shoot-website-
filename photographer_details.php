<?php
include('config.php');

if (isset($_GET['id'])) {
    $photographer_id = $_GET['id'];

    // Fetch the photographer's details
    $sql = "SELECT * FROM photographers WHERE id='$photographer_id'";
    $result = $conn->query($sql);
    $photographer = $result->fetch_assoc();
} else {
    echo "No photographer found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $photographer['name']; ?>'s Experience and Skills</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden;
        }

        .container {
            margin-top: 50px;
        }

        h2 {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7), 0 0 20px rgba(0, 255, 153, 0.5);
            text-align: center;
        }

        /* Card with glowing effect */
        .card {
            background-color: #222;
            border: none;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.4), 0 0 30px rgba(0, 255, 153, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 0 25px rgba(0, 255, 153, 0.6), 0 0 45px rgba(0, 255, 153, 0.4);
            transition: box-shadow 0.3s ease-in-out, transform 0.3s ease-in-out;
            transform: scale(1.02);
        }

        /* Image hover effect */
        img {
            width: 100%;
            border-radius: 10px;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        img:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        /* Text styles */
        h4 {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7);
        }

        p {
            font-size: 1.2rem;
            color: #ddd;
            line-height: 1.5;
        }

        /* Neon border for container */
        .container::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px solid rgba(0, 255, 153, 0.3);
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.4), 0 0 30px rgba(0, 255, 153, 0.2);
            z-index: -1;
            transition: 0.5s;
        }

        /* Background animation */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 255, 153, 0.1) 25%, rgba(0, 0, 0, 0.1) 25%);
            background-size: 50px 50px;
            z-index: -2;
            animation: backgroundMove 10s linear infinite;
        }

        @keyframes backgroundMove {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 50px 50px;
            }
        }

        /* Add a subtle zoom in effect on the text */
        .col-md-8 {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img src="uploads/<?php echo $photographer['profile_image']; ?>" alt="<?php echo $photographer['name']; ?>" class="img-fluid">
            </div>
            <div class="col-md-8">
                <h4>Name: <?php echo $photographer['name']; ?></h4>
                <p><strong>Skills:</strong> <?php echo $photographer['skills']; ?></p>
                <p><strong>Experience:</strong> <?php echo $photographer['experience']; ?></p>
                <p><strong>Brief:</strong> <?php echo $photographer['brief']; ?></p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
