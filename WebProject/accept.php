<?php
include 'protected/db.php.inc'; 
session_start();
try {
    $stmt = $pdo->prepare("SELECT t.TaskID, t.TaskName, p.ProjectTitle, t.StartDate
                           FROM tasks t
                           LEFT JOIN addproject p ON p.ProjectID = t.ProjectID
                           WHERE t.Status = 'Pending' OR t.Status IS NULL");
    $stmt->execute(); 
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching tasks: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accept Task Assignments</title>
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
           
            <a href="accept.php" class="nav-link <?php echo ($newTasks > 0) ? 'highlight' : ''; ?>">Assignments</a>
            <a href="search.php">Search and Update Task Progress</a> 
            <a href="task_search.php">Task Search</a>
                    <a href="task_details.php">Task Details</a>
        
        </nav>

        <main class="main">
            <h1>Accept Task Assignments</h1>
            <?php if (!empty($tasks)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Task ID</th>
                            <th>Task Name</th>
                            <th>Project Name</th>
                            <th>Start Date</th>
                            <th>Confirm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?php echo $task['TaskID']; ?></td>
                                <td><?php echo $task['TaskName']; ?></td>
                                <td><?php echo $task['ProjectTitle']; ?></td>
                                <td><?php echo $task['StartDate']; ?></td>
                                <td>
                                    <a href="confirm_task.php?task_id=<?php echo $task['TaskID']; ?>">Confirm</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No pending tasks available.</p>
            <?php endif; ?>
        </main>
    </div>



        <footer class="footer">
            <div>
                <img src="protected/logo.png" alt="Small Logo">
            </div>
            <div class="contact-info">
                <div class="footer_tit">
                    <span>Tap </span> &copy; 2025 <br>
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
