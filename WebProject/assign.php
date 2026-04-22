<?php
include 'protected/db.php.inc'; 
session_start();


$query_projects = 'SELECT * FROM addproject';
$stmt_projects = $pdo->prepare($query_projects);
$stmt_projects->execute();
$projects = $stmt_projects->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['select_project'])) {
    $project_id = $_POST['project_id'];


    $query_tasks = 'SELECT * 
                    FROM tasks 
                    WHERE ProjectID = :project_id
                    ORDER BY TaskID ASC';
    $stmt_tasks = $pdo->prepare($query_tasks);
    $stmt_tasks->bindParam(':project_id', $project_id, PDO::PARAM_STR);
    $stmt_tasks->execute();
    $tasks = $stmt_tasks->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Team Members to Tasks</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>

    <div class="container">
        <!-- Header -->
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
                  <a href="task.php">Task Creation Description</a>
                <a href="assign.php">Assign Team Members to Tasks</a> 
                <a href="task_search.php">Task Search</a>
                   
            </nav>

            <main class="main">
                <h1>Select a Project</h1>
                <form method="POST">
                    <select name="project_id" required>
                        <option value="">Select a project</option>
                        <?php foreach ($projects as $project) { ?>
                            <option value="<?= $project['ProjectID']; ?>"><?= $project['ProjectTitle']; ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit" name="select_project">View Tasks</button>
                </form>

                <?php if (isset($tasks)) { ?>
                    <h2>Tasks for Project: <?= $project_id; ?></h2>
                    <table border="1">
                        <tr>
                            <th>Task ID</th>
                            <th>Task Name</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Assign Team Members</th>
                        </tr>
                        <?php foreach ($tasks as $task) { ?>
                            <tr>
                                <td><?= $task['TaskID']; ?></td>
                                <td><?= $task['TaskName']; ?></td>
                                <td><?= $task['StartDate']; ?></td>
                                <td><?= $task['Status']; ?></td>
                                <td><?= $task['Priority']; ?></td>
                                <td><a href="assign_team.php?task_id=<?= $task['TaskID']; ?>">Team Allocation</a></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </main>
        </div>

        <!-- Footer -->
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

