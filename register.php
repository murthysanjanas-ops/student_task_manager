
<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name == "" || $email == "" || $password == "") {
        $message = "Please fill all the fields.";
    }
    else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "sss", $name, $email, $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $message = "Email already registered or registration failed.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Task Manager - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h1>Create Account</h1>
    <p>Register to manage your tasks</p>

    <form method="POST" action="register.php">

        <input type="text" name="name"
               placeholder="Enter your name" required>

        <input type="email" name="email"
               placeholder="Enter your email" required>

        <input type="password" name="password"
               placeholder="Create password" required>

        <button type="submit">Register</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <p>Already have an account?
        <a href="login.php">Login here</a>
    </p>
</div>

</body>
</html>
