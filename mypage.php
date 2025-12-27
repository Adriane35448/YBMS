<?php
// ALWAYS START SESSION FIRST
session_start();

// Database Connection
$conn = new mysqli("localhost", "root", "", "icpep");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Handle Delete Logic
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM graduates WHERE id=$id");
    header("location: mypage.php");
    exit();
}

// 2. Handle Insert Logic
if(isset($_POST['save'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = intval($_POST['age']);
    $year = mysqli_real_escape_string($conn, $_POST['academic_year']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
   
    $photo_name = time() . '_' . $_FILES['photo']['name'];
    $target = "uploads/" . $photo_name;

    if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)){
        $conn->query("INSERT INTO graduates (name, age, academic_year, course, photo) VALUES ('$name', '$age', '$year', '$course', '$photo_name')");
    }
    header("location: mypage.php");
    exit();
}

// Fetch the most recent entry for the "CV View"
$latest = $conn->query("SELECT * FROM graduates ORDER BY id DESC LIMIT 1");
$profile = $latest->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management - BSIT YBMS</title>
    <link rel="stylesheet" href="istyle.css">
    <link rel="stylesheet" href="astyle.css">
    <style>
        body {
            background: url('background.jpeg') no-repeat center center fixed;
            background-size: cover;
        }
        .cv-container {
            max-width: 900px;
            margin: 120px auto 50px;
            background: white;
            padding: 50px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            font-family: Arial, sans-serif;
        }
        .cv-header { text-align: center; margin-bottom: 30px; }
        .cv-header h1 { font-size: 24px; letter-spacing: 2px; }
        
        .profile-section { display: flex; justify-content: space-between; margin-top: 40px; }
        .details h2 { font-size: 20px; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 15px; }
        .details p { margin: 8px 0; font-size: 16px; }
        .details b { width: 150px; display: inline-block; }

        .photo-frame { width: 180px; height: 180px; border: 1px solid #000; overflow: hidden; background: #f9f9f9; }
        .photo-frame img { width: 100%; height: 100%; object-fit: cover; }

        /* Form Style */
        .action-form { margin-top: 50px; border-top: 2px solid #000; padding-top: 20px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px; }
        .form-grid input { padding: 10px; border: 1px solid #ccc; width: 100%; box-sizing: border-box; }
        .btn-submit { background: #4e73df; color: white; padding: 12px; border: none; cursor: pointer; grid-column: span 2; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th { background: #4e73df; color: white; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
        .del-btn { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <header class="header">
        <a href="dashboard.php" class="logo">
            <ion-icon name="shield-checkmark-outline"></ion-icon>BSIT Student Yearbook Management System
        </a>
        <nav class="nav">
            <a href="dashboard.php">Home</a>
            <a href="mypage.php">Profile</a>
            <a href="about2.php">About Us</a>
            <a href="logout.php" onclick="return confirm('Are you sure?')">Logout</a>
        </nav>
    </header>

    <div class="cv-container">
        <div class="cv-header">
            <h1>CURRICULUM VITAE</h1>
            <p>Graduate Profile Information</p>
        </div>

        <div class="profile-section">
            <div class="details">
                <h2>PERSONAL DETAILS</h2>
                <p><b>Full Name:</b> <?php echo $profile['name'] ?? '---'; ?></p>
                <p><b>Age:</b> <?php echo $profile['age'] ?? '---'; ?></p>
                <p><b>Academic Year:</b> <?php echo $profile['academic_year'] ?? '---'; ?></p>
                <p><b>Course/Degree:</b> <?php echo $profile['course'] ?? '---'; ?></p>
            </div>
            <div class="photo-frame">
                <?php if(!empty($profile['photo'])): ?>
                    <img src="uploads/<?php echo $profile['photo']; ?>">
                <?php else: ?>
                    <p style="text-align:center; padding-top:70px;">PHOTO</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="action-form">
            <h2>ACTIONS</h2>
            <form action="mypage.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="number" name="age" placeholder="Age" required>
                    <input type="text" name="academic_year" placeholder="Academic Year" required>
                    <input type="text" name="course" placeholder="Course/Degree" required>
                    <div style="grid-column: span 2;">
                        <label>Upload Photo (JPG only):</label>
                        <input type="file" name="photo" accept=".jpg" required>
                    </div>
                    <button type="submit" name="save" class="btn-submit">Add to Yearbook</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // We re-run the query here because the previous one was only for the "Latest" view
                $all_grads = $conn->query("SELECT * FROM graduates ORDER BY id DESC");
                while($row = $all_grads->fetch_assoc()): ?>
                <tr>
                    <td><img src="uploads/<?php echo $row['photo']; ?>" width="50" height="50" style="object-fit:cover;"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['course']; ?></td>
                    <td><a href="mypage.php?delete=<?php echo $row['id']; ?>" class="del-btn" onclick="return confirm('Delete?')">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>