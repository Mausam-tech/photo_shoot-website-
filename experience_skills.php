<?php
include('config.php');

// Fetch photographers' experiences and skills from the database
$sql = "SELECT * FROM photographers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience and Skills</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        h2 {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7), 0 0 20px rgba(0, 255, 153, 0.5);
        }

        .card {
            background-color: #222;
            border: none;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.4), 0 0 30px rgba(0, 255, 153, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 255, 153, 0.6), 0 0 45px rgba(0, 255, 153, 0.4);
        }

        .card-img-top {
            border-radius: 0;
            filter: grayscale(50%);
            transition: filter 0.3s ease, transform 0.3s ease;
        }

        .card-img-top:hover {
            filter: grayscale(0);
            transform: scale(1.1);
        }

        .card-title {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7);
        }

        /* Neon Button Effect for "View Details" */
        .btn-primary {
            background-color: transparent;
            color: #00ff99;
            border: 2px solid #00ff99;
            box-shadow: 0 0 10px rgba(0, 255, 153, 0.5);
            transition: background-color 0.3s ease, box-shadow 0.3s ease, color 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 255, 153, 0.4);
            transition: top 0.3s ease-in-out;
        }

        .btn-primary:hover::before {
            top: 0;
        }

        .btn-primary:hover {
            background-color: #00ff99;
            color: #111;
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.7), 0 0 30px rgba(0, 255, 153, 0.5);
        }

        .btn-primary:active {
            background-color: #00cc77;
            box-shadow: 0 0 25px rgba(0, 255, 153, 0.9), 0 0 40px rgba(0, 255, 153, 0.7);
        }

        .card-body {
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Neon light border around the page */
        .container::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border: 5px solid rgba(0, 255, 153, 0.5);
            border-radius: 15px;
            z-index: -1;
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.4), 0 0 40px rgba(0, 255, 153, 0.2);
        }

        /* Background effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 255, 153, 0.1) 25%, rgba(0, 0, 0, 0.1) 25%);
            background-size: 50px 50px;
            z-index: -1;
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
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Photographers - Experience and Skills</h2>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-4">';
                    echo '<div class="card mb-4">';
                    echo '<img src="uploads/'.$row["profile_image"].'" class="card-img-top" alt="'.$row["name"].'">';
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title">'. $row["name"] .'</h5>';
                    echo '<p class="card-text">'. $row["brief"] .'</p>';
                    echo '<a href="index.php?click=photographer_details&id='. $row["id"] .'" class="btn btn-primary">View Details</a>';
                    echo '</div></div></div>';
                }
            } else {
                echo '<p>No photographers found.</p>';
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
