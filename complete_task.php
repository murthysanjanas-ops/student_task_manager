
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];

    $sql = "UPDATE tasks
            SET status = 'Completed'
            WHERE id = ? AND user_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?message=completed");
        exit();
    } else {
        echo "Error updating task: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}
?>
