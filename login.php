<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = '$matric'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            
            header("Location: read.php");
            exit;
        } else {
            $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
        }
    } else {
        $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if (isset($error)) echo "<p style='color:black;'>$error</p>"; ?>

    <form action="login.php" method="POST">
        <label>Matric:</label>
        <input type="text" name="matric" required><br>
        
        <label>Password:</label>
        <input type="password" name="password" required><br>
        
        <input type="submit" value="Login">
    </form>
    
    <p><a href="register.php">Register</a> here if you have not.</p>
</body>
</html>