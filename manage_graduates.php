<?php 

$conn = new mysqli("localhost", "root", "", "ybms_db");

// Handle Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM graduates WHERE id=$id");
    header("location: manage_graduates.php");
}

// Handle Form Submission (Create/Update)
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $year = $_POST['academic_year'];
    $course = $_POST['course'];
    
    // Photo Upload Logic
    $photo = $_FILES['photo']['name'];
    $target = "uploads/".basename($photo);
    move_uploaded_file($_FILES['photo']['tmp_name'], $target);

    $conn->query("INSERT INTO graduates (name, age, academic_year, course, photo) VALUES ('$name', '$age', '$year', '$course', '$photo')");
    header("location: manage_graduates.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YBMS - Manage Graduates</title>
    <link rel="stylesheet" href="style_crud.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Yearbook Management System</h1>
            <p>Graduates Data Entry</p>
        </header>

        <div class="form-wrapper">
            <form action="manage_graduates.php" method="POST" enctype="multipart/form-data">
                <h3>Add New Graduate</h3>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="number" name="age" placeholder="Age" required>
                <input type="text" name="academic_year" placeholder="Academic Year (e.g., 2023-2024)" required>
                <input type="text" name="course" placeholder="Course/Degree" required>
                <label>Upload Graduation Photo:</label>
                <input type="file" name="photo" accept="image/*" required>
                <button type="submit" name="save" class="btn-save">Save Record</button>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Year</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM graduates ORDER BY id DESC");
                    while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['photo']; ?>" width="50" height="50" style="border-radius:50%;"></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['academic_year']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                        <td>
                            <a href="manage_graduates.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this record?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>