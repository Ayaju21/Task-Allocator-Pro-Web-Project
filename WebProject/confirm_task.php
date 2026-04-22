<?php
include 'protected/db.php.inc'; 
session_start();


$task_id = $_GET['task_id'] ?? null;

if ($task_id) {
    try {
     
        $stmt = $pdo->prepare("SELECT TaskID, TaskName, Description, Priority, Status, 
            Effort AS TotalEffort, Role, StartDate, EndDate, UsersID 
            FROM tasks 
            WHERE TaskID = :task_id");
        $stmt->execute(['task_id' => $task_id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error fetching task details: " . $e->getMessage());
    }
} else {
    echo "Task ID is missing!";
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($task_id && $action) {
        try {
            if ($action === 'accept') {
               
                $stmt = $pdo->prepare("UPDATE tasks SET Status = 'Active' WHERE TaskID = :task_id");
                $stmt->execute(['task_id' => $task_id]);

                $_SESSION['success'] = "Task successfully accepted and activated.";
            } elseif ($action === 'reject') {
            
                $stmt = $pdo->prepare("UPDATE tasks SET UsersID = NULL, Role = NULL, ContributionPercentage = NULL WHERE TaskID = :task_id");
                $stmt->execute(['task_id' => $task_id]);

                $_SESSION['success'] = "Task assignment successfully rejected.";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error processing task action: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Invalid action or task ID.";
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?task_id=" . $task_id);
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Confirmation</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
<div class="container">
    <header class="header">
        <div class="logo">
            <a href="index.php">
                Tap
                <img src="protected/logo.png" alt="Logo">
            </a>
        </div>
        <div class="nav-links">
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
                <div class="user-profile">
                    <a href="profile.php">
                        <img src="uploads/users.jpg" alt="User Photo" class="user-photo">
                    </a>
                    <a href="profile.php"><?php echo $_SESSION['username']; ?></a>
                </div>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Sign-up</a>
                
            <?php endif; ?>
        </div>
    </header>

    <div class="main-container">
        <nav class="nav">
            <a href="accept.php" class="nav-link">Assignments</a>
            <a href="search.php">Search and Update Task Progress</a> 
            <a href="task_search.php">Task Search</a>
            
        </nav>
        <main class="main">
            <h1>Task Confirmation</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if ($task): ?>
                <form action="" method="post">
                    <label for="task_id">Task ID</label>
                    <input type="text" id="task_id" name="task_id" value="<?php echo htmlspecialchars($task['TaskID']); ?>" readonly>

                    <label for="task_name">Task Title</label>
                    <input type="text" id="task_name" value="<?php echo htmlspecialchars($task['TaskName']); ?>" readonly>

                    <label for="description">Description</label>
                    <textarea id="description" readonly><?php echo htmlspecialchars($task['Description']); ?></textarea>

                    <label for="priority">Priority</label>
                    <input type="text" id="priority" value="<?php echo htmlspecialchars($task['Priority']); ?>" readonly>

                    <label for="status">Status</label>
                    <input type="text" id="status" value="<?php echo htmlspecialchars($task['Status'] ?? 'No status available'); ?>" readonly>

                    <label for="total_effort">Total Effort</label>
                    <input type="text" id="total_effort" value="<?php echo htmlspecialchars($task['TotalEffort']); ?>" readonly>

                    <label for="role">Role</label>
                    <input type="text" id="role" value="<?php echo htmlspecialchars($task['Role'] ?? 'No role assigned'); ?>" readonly>

                    <label for="start_date">Start Date</label>
                    <input type="text" id="start_date" value="<?php echo htmlspecialchars($task['StartDate']); ?>" readonly>

                    <label for="end_date">End Date</label>
                    <input type="text" id="end_date" value="<?php echo htmlspecialchars($task['EndDate']); ?>" readonly>

                  
                    <div class="buttons">
                        <button type="submit" name="action" value="accept" class="button">Accept Task</button>
                        <button type="submit" name="action" value="reject" class="button">Reject Task</button>
                    </div>
                </form>
            <?php else: ?>
                <p>Task not found or already processed.</p>
            <?php endif; ?>
        </main>
    </div>

    <footer class="footer">
        <div>
            <img src="protected/logo.png" alt="Small Logo">
        </div>
        <div class="contact-info">
            <div class="footer_tit">
                <span>Tap</span> &copy; 2025 <br>
            </div>
            Phone: +97053847574<br>
            Email: contact@tap.com<br>
            Location: Al-Ersal street, Ramallah, Palestine<br>
            <a href="about.php">About Us</a>
        </div>
    </footer>
</div>
</body>
</html>