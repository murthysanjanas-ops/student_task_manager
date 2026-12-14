
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Retrieve all tasks from the database
$sql = "SELECT * FROM tasks
        WHERE user_id = ?
        ORDER BY due_date ASC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Task Manager</title>
    <link rel="stylesheet" href="./style.css?v=2">
</head>

<body>

    <header>
        <h1>Student Task Manager</h1>
        <p>Organize your studies. Stay productive.</p>
    </header>

    <main>

  
<?php
if (isset($_GET['message'])) {

    if ($_GET['message'] == 'success') {
        echo "<p class='success'>Task added successfully!</p>";
    }

    if ($_GET['message'] == 'completed') {
        echo "<p class='success'>Task marked as completed!</p>";
    }

    if ($_GET['message'] == 'deleted') {
        echo "<p class='success'>Task deleted successfully!</p>";
    }

}

?>


        <section class="welcome">
            <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
            <p>Welcome to your Student Task Manager dashboard.</p>

<div class="dashboard-info">
    <p>Logged in as: 
        <strong><?php echo htmlspecialchars($user_name); ?></strong>
    </p>
</div>
            <p>Manage your assignments and deadlines in one place.</p>
            <a href="logout.php" class="logout-btn">Logout</a>
        </section>

        <section class="task-form">
            <h2>Add New Task</h2>

            <form action="add_task.php" method="POST">

                <label>Task Title</label>
                <input type="text" name="title"
                       placeholder="Enter assignment title" required>

                <label>Description</label>
                <textarea name="description"
                          placeholder="Enter task description"></textarea>

                <label>Due Date</label>
                <input type="date" name="due_date" required>

                <button type="submit">Add Task</button>

            </form>
        </section>

       
<section class="tasks">

    <h2>My Tasks</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <div class="task-card">

            <h3>
                <?php echo htmlspecialchars($row['title']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($row['description']); ?>
            </p>

            <p>
                <strong>Due Date:</strong>
                <?php echo htmlspecialchars($row['due_date']); ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?php echo htmlspecialchars($row['status']); ?>
            </p>

<?php if ($row['status'] == 'Pending') { ?>

    <form action="complete_task.php" method="POST">
        <input type="hidden" name="id"
               value="<?php echo $row['id']; ?>">

        <button type="submit">
            Mark as Completed
        </button>
    </form>

<?php } else { ?>

    <p class="completed-text">Task completed!</p>

<?php } ?>

<form action="delete_task.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this task?');">

    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">

    <button type="submit" class="delete-btn">
        Delete Task
    </button>

</form>


        </div>

    <?php
        }

    } else {
        echo "<p>No tasks added yet.</p>";
    }
    ?>

</section>


    </main>

</body>
</html>
