<?php
include 'protected/db.php.inc';
session_start();


$projects = $pdo->query("SELECT ProjectID, ProjectTitle FROM addproject")->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $taskName = $_POST['task_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $projectId = $_POST['project'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $effort = $_POST['effort'] ?? '';
    $priority = $_POST['priority'] ?? 'Low';
    $status = $_POST['status'] ?? 'Pending';
    $errors = [];

  
    if ($projectId) {
        $project = $pdo->prepare("SELECT StartDate, EndDate FROM addproject WHERE ProjectID = ?");
        $project->execute([$projectId]);
        $projectData = $project->fetch(PDO::FETCH_ASSOC);

        if (!$projectData) {
            $errors[] = "Invalid project selected.";
        } else {
            $projectStartDate = $projectData['StartDate'];
            $projectEndDate = $projectData['EndDate'];
        }
    } else {
        $errors[] = "Project is required.";
    }

   
    if (empty($taskName)) $errors[] = "Task Name is required.";
    if (empty($description)) $errors[] = "Description is required.";
    if (empty($startDate)) $errors[] = "Start Date is required.";
    if (empty($endDate)) $errors[] = "End Date is required.";
    if (empty($effort)) $errors[] = "Effort is required.";
    if (!empty($startDate) && isset($projectStartDate) && $startDate < $projectStartDate) {
        $errors[] = "Start Date cannot be earlier than the project's start date.";
    }
    if (!empty($endDate) && isset($projectEndDate) && $endDate > $projectEndDate) {
        $errors[] = "End Date cannot exceed the project's end date.";
    }
    if (!empty($startDate) && !empty($endDate) && $startDate > $endDate) {
        $errors[] = "Start Date cannot be later than End Date.";
    }

    if (empty($errors)) {
      
        $stmt = $pdo->prepare("
            INSERT INTO tasks (TaskName, Description, ProjectID, StartDate, EndDate, Effort, Priority, Status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$taskName, $description, $projectId, $startDate, $endDate, $effort, $priority, $status]);

        $taskId = $pdo->lastInsertId();
        $success ="Task <strong>$taskName</strong> successfully created with ID: $taskId!";

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Creation</title>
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
                <?php if (isset($_SESSION['role'])): ?>
                    <?php if ($_SESSION['role'] == 'manager'): ?>
                        <a href="add.php">Add Project Task Description</a>
                        <a href="allocate.php">Allocate Team Leader to Project</a>
                        <a href="task_search.php">Task Search</a>
                  

                    <?php elseif ($_SESSION['role'] == 'project_leader'): ?>
                        <a href="task.php">Task Creation Description</a>
                        <a href="assign.php">Assign Team Members to Task</a>
                        <a href="task_search.php">Task Search</a>
                   
                    <?php elseif ($_SESSION['role'] == 'team_member'): ?>
                        <a href="team_member_dashboard.php">Team Member Dashboard</a>
                        <a href="task_search.php">Task Search</a>
                   
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

         
            <main class="main">
                <h1>Task Creation Description</h1>

                <?php if (!empty($errors)): ?>
                    <div class="error">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

                <form action="" method="post" enctype="multipart/form-data" class="form-grid">
                    <label for="task_name">Task Name:</label>
                    <input type="text" id="task_name" name="task_name" value="<?php echo $taskName ?? ''; ?>" placeholder="Enter task name" required>

                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="4" placeholder="Enter task description" required><?php echo $description ?? ''; ?></textarea>

                    <label for="project">Project:</label>
                    <select id="project" name="project" required>
                        <option value="">Select a project</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?php echo $project['ProjectID']; ?>" <?php echo (isset($projectId) && $projectId == $project['ProjectID']) ? 'selected' : ''; ?>>
                                <?php echo $project['ProjectTitle']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" value="<?php echo $startDate ?? ''; ?>" required>

                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" value="<?php echo $endDate ?? ''; ?>" required>

                    <label for="effort">Effort (in man-months):</label>
                    <input type="number" id="effort" name="effort" min="0.1" step="0.1" value="<?php echo $effort ?? ''; ?>" placeholder="Enter effort" required>

                    <label for="priority">Priority:</label>
                    <select id="priority" name="priority">
                        <option value="Low" <?php echo (isset($priority) && $priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                        <option value="Medium" <?php echo (isset($priority) && $priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="High" <?php echo (isset($priority) && $priority == 'High') ? 'selected' : ''; ?>>High</option>
                    </select>

                    <label for="status">Status:</label>
                    <select id="status" name="status">
                        <option value="Pending" <?php echo (isset($status) && $status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo (isset($status) && $status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Completed" <?php echo (isset($status) && $status == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                    </select>

                    <button type="submit">Create Task</button>
                        
                </form>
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
