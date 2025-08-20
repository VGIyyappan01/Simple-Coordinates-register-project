<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>

    <div class="container">
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="login-form" onsubmit="return validateForm()">
            <div class="login-form-container">
                <div>
                    <img src="logo.png" alt="Logo" class="logo">
                </div>
                 <!-- Side image, visible on desktop only -->
         <!-- <div class="side-image">
            <img src="side-image.jpg" alt="Side Image">
        </div>  -->
                <input type="text" name="username" id="username" placeholder="Username" required>
                <div class="password-container">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <!-- <button type="button" onclick="togglePassword()"></button> -->
                </div>
                <?php if (!empty($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                <input type="submit" value="Login">
                <div class="links">
                    <a href="registration.php">New User</a>
                    <a href="help.php">Help</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        function validateForm() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (username === '' || password === '') {
                alert('Both fields are required.');
                return false;
            }
            return true;
        }

        // function togglePassword() {
        //     const passwordField = document.getElementById('password');
        //     const toggleButton = passwordField.nextElementSibling;

        //     if (passwordField.type === 'password') {
        //         passwordField.type = 'text';
        //         toggleButton.textContent = 'Hide';
        //     } else {
        //         passwordField.type = 'password';
        //         toggleButton.textContent = 'Show';
        //     }
        // }
    </script>

</body>
</html>





<?php
session_start();

$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "aquilate_byb";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("CALL sp_validate(?, ?, @is_valid)");
    $stmt->bind_param("ss", $username, $password);  
    $stmt->execute();

    $result = $conn->query("SELECT @is_valid AS is_valid");
    $row = $result->fetch_assoc();
    if ($row['is_valid'] == 1) {
        
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        
        header("Location: dashboard.php");  
        exit();
    } else {
    
        $error = "Invalid username or password!";
    }
    $stmt->close();
} else {
    
    $error = "Username or password is missing!";
}

$conn->close();
?>
