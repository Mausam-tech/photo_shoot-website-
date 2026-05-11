<?php
include('config.php');

// Handle Add/Update/Delete actions
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $brief = $_POST['brief'];

    // Handle profile image upload
    $profile_image = $_FILES['profile_image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
    move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);

    $sql = "INSERT INTO photographers (name, skills, experience, brief, profile_image) 
            VALUES ('$name', '$skills', '$experience', '$brief', '$profile_image')";
    $conn->query($sql);
} elseif (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $skills = $_POST['skills'];
    $experience = $_POST['experience'];
    $brief = $_POST['brief'];

    // Handle profile image upload
    $profile_image = $_FILES['profile_image']['name'];
    if ($profile_image != '') {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
        $sql = "UPDATE photographers SET name='$name', skills='$skills', experience='$experience', brief='$brief', profile_image='$profile_image' WHERE id='$id'";
    } else {
        $sql = "UPDATE photographers SET name='$name', skills='$skills', experience='$experience', brief='$brief' WHERE id='$id'";
    }

    $conn->query($sql);
} elseif (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM photographers WHERE id='$id'";
    $conn->query($sql);
}

// Fetch photographers for display
$sql = "SELECT * FROM photographers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Experience and Skills</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Manage Photographers' Experience and Skills</h2>

        <!-- Form for adding/updating photographers -->
        <form action="manage_experience.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="photographer_id">
            <div class="form-group">
                <label for="name">Photographer's Name</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>
            <div class="form-group">
                <label for="skills">Skills</label>
                <input type="text" class="form-control" name="skills" id="skills" required>
            </div>
            <div class="form-group">
                <label for="experience">Experience</label>
                <textarea class="form-control" name="experience" id="experience" required></textarea>
            </div>
            <div class="form-group">
                <label for="brief">Brief (Short Description)</label>
                <textarea class="form-control" name="brief" id="brief" required></textarea>
            </div>
            <div class="form-group">
                <label for="profile_image">Profile Image</label>
                <input type="file" class="form-control" name="profile_image" id="profile_image">
            </div>
            <button type="submit" name="add" class="btn btn-success">Add Photographer</button>
            <button type="submit" name="update" class="btn btn-primary">Update Photographer</button>
        </form>

        <!-- List of photographers -->
        <h3 class="mt-5">Photographers</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Skills</th>
                    <th>Experience</th>
                    <th>Brief</th>
                    <th>Profile Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>'.$row['id'].'</td>';
                        echo '<td>'.$row['name'].'</td>';
                        echo '<td>'.$row['skills'].'</td>';
                        echo '<td>'.$row['experience'].'</td>';
                        echo '<td>'.$row['brief'].'</td>';
                        echo '<td><img src="uploads/'.$row['profile_image'].'" alt="'.$row['name'].'" width="50"></td>';
                        echo '<td>';
                        echo '<form action="manage_experience.php" method="POST" class="d-inline">';
                        echo '<input type="hidden" name="id" value="'.$row['id'].'">';
                        echo '<button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>';
                        echo '</form>';
                        echo '</td></tr>';
                    }
                } else {
                    echo '<tr><td colspan="7">No photographers found.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // JavaScript to handle update operation
        function populateForm(id, name, skills, experience, brief, profile_image) {
            document.getElementById('photographer_id').value = id;
            document.getElementById('name').value = name;
            document.getElementById('skills').value = skills;
            document.getElementById('experience').value = experience;
            document.getElementById('brief').value = brief;
        }
    </script>
</body>
</html>
