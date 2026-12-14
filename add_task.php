
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    if ($title == "" || $due_date == "") {
        die("Please enter the task title and due date.");
    }

    $sql = "INSERT INTO tasks
            (title, description, due_date, user_id)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sssi",
        $title, $description, $due_date, $user_id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?message=success");
        exit();
    } else {
        echo "Error adding task: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>
