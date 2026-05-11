<?php
session_start();
require 'config.php'; // Adjust the path to your database connection script

$sql = "SELECT * FROM portfolio ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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

        h1 {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7), 0 0 20px rgba(0, 255, 153, 0.5);
            text-align: center;
        }

        .portfolio-item {
            background-color: #222;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.4), 0 0 30px rgba(0, 255, 153, 0.2);
            margin-bottom: 30px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .portfolio-item:hover {
            box-shadow: 0 0 25px rgba(0, 255, 153, 0.6), 0 0 45px rgba(0, 255, 153, 0.4);
            transform: scale(1.02);
        }

        .portfolio-item img {
            width: 100%;
            height: auto;
            transition: transform 0.3s, filter 0.3s;
        }

        .portfolio-item:hover img {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
        }

        .portfolio-item:hover .overlay {
            opacity: 1;
        }

        .overlay h4 {
            font-size: 1.5rem;
            font-weight: bold;
            color: #00e6e6;
            text-shadow: 0 0 10px #00e6e6, 0 0 20px #00e6e6;
        }

        .overlay p {
            font-size: 1rem;
            color: #fff;
            text-shadow: 0 0 10px #00e6e6, 0 0 20px #00e6e6;
        }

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

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: none;
            background-color: #00e6e6;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 24px;
            align-items: center;
            justify-content: center;
            display: flex;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        .back-to-top:hover {
            background-color: #009999;
            box-shadow: 0 0 20px #00e6e6;
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <h1 class="mb-4">Portfolio</h1>
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="portfolio-item">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <div class="overlay">
                                <div>
                                    <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No portfolio items found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTopBtn">↑</button>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS for Back to Top -->
    <script>
        // Show the button when the user scrolls down
        window.onscroll = function() {
            const backToTopBtn = document.getElementById('backToTopBtn');
            if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                backToTopBtn.style.display = 'flex';
            } else {
                backToTopBtn.style.display = 'none';
            }
        };

        // Scroll to the top of the document when the button is clicked
        document.getElementById('backToTopBtn').onclick = function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };
    </script>

</body>
</html>

<?php $conn->close(); ?>
