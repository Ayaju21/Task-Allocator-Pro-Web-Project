<?php
include 'protected/db.php.inc'; 

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskID = $_POST['task_id'] ?? '';
    $taskName = $_POST['task_name'] ?? '';
    $projectName = $_POST['project_name'] ?? '';

    
    $query = "SELECT t.TaskID, t.TaskName, ap.ProjectTitle, t.Status, t.Progress
          FROM tasks t
          JOIN addproject ap ON t.ProjectID = ap.ProjectID
          WHERE 1=1";

    if ($taskID) {
        $query .= " AND t.TaskID = :taskID";
    }
    if ($taskName) {
        $query .= " AND t.TaskName LIKE :taskName";
    }
    if ($projectName) {
        $query .= " AND ap.ProjectTitle LIKE :projectName"; 
    }

    try {
        $stmt = $pdo->prepare($query); 

       
        if ($taskID) {
            $stmt->bindValue(':taskID', $taskID, PDO::PARAM_INT);
        }
        if ($taskName) {
            $stmt->bindValue(':taskName', '%' . $taskName . '%', PDO::PARAM_STR);
        }
        if ($projectName) {
            $stmt->bindValue(':projectName', '%' . $projectName . '%', PDO::PARAM_STR);
        }

      
        $stmt->execute();

      
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error fetching tasks: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Task Progress</title>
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
                        <a href="profile.php"><img src="uploads/users.jpg" alt="User Photo" class="user-photo"></a>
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
                <?php if (isset($_SESSION['role'])): ?>
                    <?php if ($_SESSION['role'] == 'manager'): ?>
                        <a href="add.php">Add Project Task Description</a>
                        <a href="allocate.php">Allocate Team Leader to Project</a>
                        <a href="task_search.php">Task Search</a>
                   

                    <?php elseif ($_SESSION['role'] == 'project_leader'): ?>
                        <a href="task.php">Task Creation Description</a>
                        <a href="assign.php">Assign Team Members to Tasks</a>
                        <a href="task_search.php">Task Search</a>
                   
                    <?php elseif ($_SESSION['role'] == 'team_member'): ?>
                        <a href="accept.php" class="nav-link">Assignments</a>
                        <a href="search.php">Search and Update Task Progress</a> 
                        <a href="task_search.php">Task Search</a>
                   
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <main class="main">
                <h1>Search Task Progress</h1>
                
                <form action="" method="post">
                    <input type="text" name="task_id" placeholder="Search by Task ID" value="<?php echo $taskID ?? ''; ?>">
                    <input type="text" name="task_name" placeholder="Search by Task Name" value="<?php echo $taskName ?? ''; ?>">
                    <input type="text" name="project_name" placeholder="Search by Project Title" value="<?php echo $projectName ?? ''; ?>">
                    <button type="submit">Search</button>
                </form>

                <h2>Task Results:</h2>
                <table>
                    <tr>
                        <th>Task ID</th>
                        <th>Task Name</th>
                        <th>Project Name</th>
                        <th>Progress</th>
                        <th>Update</th>
                    </tr>
                    <?php if (isset($tasks)): ?>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?php echo $task['TaskID']; ?></td>
                                <td><?php echo $task['TaskName']; ?></td>
                                <td><?php echo $task['ProjectTitle']; ?></td>
                                <td><?php echo $task['Progress']; ?>%</td>
                                
                                <td><a href="update.php?task_id=<?php echo $task['TaskID']; ?>">Update</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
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
