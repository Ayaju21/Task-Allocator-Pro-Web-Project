<?php
include 'protected/db.php.inc';
session_start();

if (isset($_GET['task_id'])) {
    $taskID = $_GET['task_id'];

    
    try {
        $stmt = $pdo->prepare("
            SELECT tasks.*, addproject.ProjectTitle 
            FROM tasks 
            INNER JOIN addproject ON tasks.ProjectID = addproject.ProjectID
            WHERE tasks.TaskID = :taskID
        ");
        $stmt->execute([':taskID' => $taskID]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$task) {
            die("Task not found");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $progress = isset($_POST['progress']) ? intval($_POST['progress']) : 0;
            $status = $_POST['status'] ?? 'Pending';
        
            $valid = true;
            $error = '';
        
           
            if ($progress == 100 && $status !== 'Completed') {
                $valid = false;
                $error = "Status must be 'Completed' when progress is 100%.";
            } elseif ($progress > 0 && $progress < 100 && $status !== 'In Progress') {
                $valid = false;
                $error = "Status must be 'In Progress' when progress is between 1% and 99%.";
            } elseif ($progress == 0 && $status !== 'Pending') {
                $valid = false;
                $error = "Status must be 'Pending' when progress is 0%.";
            }
        
           
            if ($valid) {
                try {
              
                    $updateSQL = "UPDATE tasks SET Progress = :progress, Status = :status WHERE TaskID = :taskID";
                    $stmt = $pdo->prepare($updateSQL);
                    $stmt->execute([ ':progress' => $progress, ':status' => $status, ':taskID' => $taskID ]);
                    $success = "Task updated successfully.";
                } catch (PDOException $e) {
                    $error = "Error updating task: " . $e->getMessage();
                }
            }
        }
    } catch (PDOException $e) {
        $error = "Error fetching task details: " . $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task Progress</title>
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
                <h1>Update Task Progress</h1>
            
                <?php if (isset($success) && !$error): ?>
    <div class="success-message"><?php echo $success; ?></div>
<?php elseif (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

                <form method="POST">
                    <fieldset>
                        
                        <legend>Task Details</legend>
                        <p><strong>Task ID:</strong> <?php echo $task['TaskID']; ?></p>
                        <p><strong>Task Name:</strong> <?php echo $task['TaskName']; ?></p>
                        <p><strong>Project Name:</strong> <?php echo $task['ProjectTitle']; ?></p>
                        <p><strong>Current Progress:</strong> <?php echo $task['Progress']; ?>%</p>
                        <p><strong>Current Status:</strong> <?php echo $task['Status']; ?></p>
                    </fieldset>
                    <br><br>

                    <fieldset>
                        <legend>Update Task Progress</legend>
                        <label for="progress">Progress: </label>
                        <input type="range" id="progress" name="progress" min="0" max="100" value="<?php echo $task['Progress']; ?>" step="1" onchange="updateStatus(this.value)">
                        <span id="progressValue"><?php echo $task['Progress']; ?>%</span>
                        <br><br>

                        <label for="status">Status: </label>
                        <select name="status" id="status">
                            <option value="Pending" <?php echo ($task['Status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="In Progress" <?php echo ($task['Status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Completed" <?php echo ($task['Status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </fieldset>
                    <br><br>

                    <button type="submit">Save Changes</button>
                    <button type="button" onclick="window.location.href='index.php'">Cancel</button>
                </form>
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

    <script>
   
    const progressSlider = document.getElementById('progress');
    const progressValue = document.getElementById('progressValue');
    const statusDropdown = document.getElementById('status');
    const form = document.querySelector("form");

    progressSlider.oninput = function() {
        progressValue.textContent = this.value + '%';
        updateStatus(this.value);
    };

    function updateStatus(progress) {
     
        if (progress == 100) {
            statusDropdown.value = 'Completed';
        } else if (progress > 0) {
            statusDropdown.value = 'In Progress';
        } else {
            statusDropdown.value = 'Pending';
        }
    }

  
    form.onsubmit = function(event) {
        const progress = progressSlider.value;
        const status = statusDropdown.value;

        if (progress === "" || status === "") {
            event.preventDefault();
            alert("Please select a status and set a progress value before submission.");
        }
    };
</script>

</body>
</html>
