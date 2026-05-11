<?php
require 'config.php'; // Ensure you include your database connection

// Define sorting and filtering parameters
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

// Prepare SQL query
$sql = "SELECT * FROM gallery WHERE image_url LIKE ? ORDER BY $sort DESC";
$stmt = $conn->prepare($sql);
$searchTerm = "%$filter%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
$images = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden;
        }

        h1 {
            color: #00ff99;
            text-shadow: 0 0 10px rgba(0, 255, 153, 0.7), 0 0 20px rgba(0, 255, 153, 0.5);
            text-align: center;
            margin-top: 50px;
        }

        .gallery-container {
            margin-top: 20px;
            padding: 20px;
            border-radius: 10px;
            background-color: rgba(34, 34, 34, 0.9);
            box-shadow: 0 0 20px rgba(0, 255, 153, 0.5);
        }

        .card {
            background-color: #222;
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 255, 153, 0.2), 0 0 25px rgba(0, 255, 153, 0.2);
            transition: box-shadow 0.3s ease-in-out, transform 0.3s ease-in-out;
        }

        .card:hover {
            box-shadow: 0 0 25px rgba(0, 255, 153, 0.6), 0 0 45px rgba(0, 255, 153, 0.4);
            transform: scale(1.02);
        }

        .card-img-top {
            max-height: 200px;
            object-fit: cover;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px 10px 0 0;
        }

        .card-text {
            color: #fff;
            text-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
        }

        .filter-sort input, .filter-sort select, .filter-sort button {
            background-color: rgba(34, 34, 34, 0.7);
            color: #00ff99;
            border: 1px solid #00ff99;
            box-shadow: 0 0 10px rgba(0, 255, 153, 0.3);
        }

        .filter-sort button:hover {
            background-color: #00ff99;
            color: #000;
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
    </style>
</head>
<body>
    <div class="container gallery-container">
        <h1>Gallery</h1>
        
        <!-- Filter and Sort -->
        <div class="filter-sort">
            <form action="gallery.php" method="get" class="d-flex justify-content-between">
                <input type="text" name="filter" class="form-control me-2" placeholder="Search..." value="<?php echo htmlspecialchars($filter); ?>">
                <select name="sort" class="form-select">
                    <option value="created_at" <?php echo ($sort == 'created_at') ? 'selected' : ''; ?>>Sort by Date</option>
                </select>
                <button type="submit" class="btn btn-primary ms-2">Apply</button>
            </form>
        </div>

        <div class="row">
            <?php if (!empty($images)): ?>
                <?php foreach ($images as $image): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($image['image_url']); ?>" class="card-img-top" alt="Image">
                            <div class="card-body">
                                <p class="card-text">Uploaded on: <?php echo date('F j, Y', strtotime($image['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No images found.</p>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
