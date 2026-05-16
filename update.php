<?php
session_start();
include 'db.php';

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $sql = "SELECT * FROM users WHERE matric = '$matric'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $update_sql = "UPDATE users SET name = '$name', role = '$role' WHERE matric = '$old_matric'";

    if ($conn->query($update_sql) === TRUE) {
        header("Location: read.php"); 
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Update User</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="old_matric" value="<?php echo $user['matric']; ?>">

        <label>Matric:</label>
        <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly><br>

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br>

        <label>Access Level:</label>
        <select name="role" required>
            <option value="lecturer" <?php if($user['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
            <option value="student" <?php if($user['role'] == 'student') echo 'selected'; ?>>Student</option>
        </select><br>

        <input type="submit" value="Update">
        <a href="read.php">Cancel</a> </form>
</body>
</html>