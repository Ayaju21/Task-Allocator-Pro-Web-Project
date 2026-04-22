<?php

include 'protected/db.php.inc';
session_start();


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
if (isset($_GET['task_id'])) {
    $task_id = $_GET['task_id'];

    try {
       
        $query = "SELECT tasks.TaskID, tasks.TaskName, tasks.Description, tasks.Status, tasks.Priority, tasks.StartDate, tasks.EndDate, tasks.Progress, addproject.ProjectTitle
                  FROM tasks
                  INNER JOIN addproject ON tasks.ProjectID = addproject.ProjectID
                  WHERE tasks.TaskID = :task_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':task_id' => $task_id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

      
        $query_team = "SELECT users.Name, users.Photo, users.UsersID, tasks.StartDate, tasks.EndDate, tasks.Effort
                       FROM tasks
                       INNER JOIN users ON tasks.UsersID = users.UsersID
                       WHERE tasks.TaskID = :task_id";

        $stmt = $pdo->prepare($query_team);
        $stmt->bindParam(':task_id', $task_id, PDO::PARAM_INT);
        $stmt->execute();
        $team_members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        $error = "Error fetching task details: " . $e->getMessage();
    }
} else {
    header("Location: task_search.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Details</title>
    <link rel="stylesheet" href="styles/styles.css">
   
</head>
<body class="task-detail-page">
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
                    <a href="accept.php">Assignments</a>
                    <a href="search.php">Search Task Progress</a>
                    <a href="task_search.php">Task Search</a>
                    
                <?php endif; ?>
            <?php endif; ?>
        </nav>

      
        <main class="main">
            <h1>Task Details Page Description</h1>

        <div class="content-sections">
         
            <div class="task-info">
                <h1>Task Details</h1>
                <p><strong>TaskID:</strong> <?php echo htmlspecialchars($task['TaskID']); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($task['TaskName']); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($task['Description']); ?></p>
                <p><strong>Project:</strong> <?php echo htmlspecialchars($task['ProjectTitle']); ?></p>
                <p><strong>Start Date:</strong> <?php echo $task['StartDate']; ?></p>
                <p><strong>End Date:</strong> <?php echo $task['EndDate']; ?></p>
                <p><strong>Completion:</strong> <?php echo $task['Progress']; ?>%</p>
                <p><strong>Status:</strong> <?php echo $task['Status']; ?></p>
                <p><strong>Priority:</strong> <?php echo $task['Priority']; ?></p>
            </div>

            <div class="team-members">
                <h1>Team Members</h1>
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>MemberID</th>
                            <th>Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Effort Allocated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (is_array($team_members) && count($team_members) > 0): ?>
                            <?php foreach ($team_members as $member): ?>
                                <tr>
                                    <td>
                                    <img src="uploads/users.jpg" alt="User Photo">
                                    </td>
                                    <td><?php echo $member['UsersID']; ?></td>
                                    <td><?php echo $member['Name']; ?></td>
                                    <td><?php echo $member['StartDate']; ?></td>
                                    <td><?php echo $member['EndDate']; ?></td>
                                    <td><?php echo $member['Effort']; ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No team members found for this task.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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