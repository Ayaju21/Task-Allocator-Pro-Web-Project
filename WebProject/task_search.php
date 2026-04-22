<?php

include 'protected/db.php.inc';
session_start();


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}


$tasks = [];
$sortColumn = $_GET['sort'] ?? 'TaskID'; 
$sortOrder = $_GET['order'] ?? 'ASC'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $priority = $_POST['priority'] ?? '';
    $status = $_POST['status'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $project = $_POST['project'] ?? '';

    try {
        $query = "SELECT tasks.TaskID, tasks.TaskName, tasks.Status, tasks.Priority, tasks.StartDate, tasks.EndDate, tasks.Progress, addproject.ProjectTitle
                  FROM tasks
                  INNER JOIN addproject ON tasks.ProjectID = addproject.ProjectID";

        $params = [];

        if ($priority) {
            $query .= " AND tasks.Priority = :priority";
            $params[':priority'] = $priority;
        }
        if ($status) {
            $query .= " AND tasks.Status = :status";
            $params[':status'] = $status;
        }
        if ($startDate && $endDate) {
            $query .= " AND tasks.EndDate BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $startDate;
            $params[':end_date'] = $endDate;
        }
        if ($project) {
            $query .= " AND addproject.ProjectTitle LIKE :project";
            $params[':project'] = '%' . $project . '%';
        }
        if ($_SESSION['role'] === 'manager') {
        } elseif ($_SESSION['role'] === 'project_leader') {
            if (isset($_SESSION['users_id'])) {
                $query .= " AND addproject.UsersID = :users_id";
                $params[':users_id'] = $_SESSION['users_id'];
            }
        } elseif ($_SESSION['role'] === 'team_member') {
            if (isset($_SESSION['users_id'])) {
                $query .= " AND tasks.UsersID = :users_id";
                $params[':users_id'] = $_SESSION['users_id'];
            }
        }

        
        $query .= " ORDER BY $sortColumn $sortOrder";

       
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        $error = "Error fetching tasks: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Search Functionality Description</title>
  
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
                    <a href="accept.php">Assignments</a>
                    <a href="search.php">Search Task Progress</a>
                    <a href="task_search.php">Task Search</a>
                    

                <?php endif; ?>
            <?php endif; ?>
        </nav>

    
        <main class="main">
            <h1>Task Search Functionality Description</h1>
            <form method="POST" class="search-form">
                <fieldset>
                    <legend>Search Filters</legend>

                    <label for="priority">Priority:</label>
                    <select name="priority" id="priority">
                        <option value="">Priority</option>
                        <option value="Low" <?php echo isset($priority) && $priority == 'Low' ? 'selected' : ''; ?>>Low</option>
                        <option value="Medium" <?php echo isset($priority) && $priority == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="High" <?php echo isset($priority) && $priority == 'High' ? 'selected' : ''; ?>>High</option>
                    </select>

                    <label for="status">Status:</label>
                    <select name="status" id="status">
                        <option value="">Status</option>
                        <option value="Pending" <?php echo isset($status) && $status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo isset($status) && $status == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Completed" <?php echo isset($status) && $status == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>

                    <label for="start_date">Start Date:</label>
                    <input type="date" name="start_date" id="start_date" value="<?php echo $startDate ?? ''; ?>">

                    <label for="end_date">End Date:</label>
                    <input type="date" name="end_date" id="end_date" value="<?php echo $endDate ?? ''; ?>">

                    <label for="project">Project:</label>
                    <input type="text" name="project" id="project" value="<?php echo $project ?? ''; ?>" placeholder="Enter project name">

                    <button type="submit">Search</button>
                </fieldset>
            </form>

            <?php if (!empty($tasks)): ?>
                <table class="task-table" border="1">
    <thead>
    <tr>
    <th><a href="?sort=TaskID&order=<?php echo $sortColumn == 'TaskID' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Task ID</a></th>
    <th><a href="?sort=TaskName&order=<?php echo $sortColumn == 'TaskName' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Title</a></th>
    <th><a href="?sort=ProjectTitle&order=<?php echo $sortColumn == 'ProjectTitle' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Project</a></th>
    <th><a href="?sort=Status&order=<?php echo $sortColumn == 'Status' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Status</a></th>
    <th><a href="?sort=Priority&order=<?php echo $sortColumn == 'Priority' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Priority</a></th>
    <th><a href="?sort=StartDate&order=<?php echo $sortColumn == 'StartDate' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Start Date</a></th>
    <th><a href="?sort=EndDate&order=<?php echo $sortColumn == 'EndDate' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">End Date</a></th>
    <th><a href="?sort=Progress&order=<?php echo $sortColumn == 'Progress' && $sortOrder == 'ASC' ? 'DESC' : 'ASC'; ?>">Completion %</a></th>
</tr>

    </thead>
    <tbody>
        <?php foreach ($tasks as $task): ?>
            <tr>
            <td>
    <a href="task_details.php?task_id=<?php echo $task['TaskID']; ?>"><?php echo $task['TaskID']; ?></a>
</td>

                   
                <td><?php echo $task['TaskName']; ?></td>
                <td><?php echo $task['ProjectTitle']; ?></td>
                <td class="status-<?php echo strtolower(str_replace(' ', '-', $task['Status'])); ?>"><?php echo $task['Status']; ?></td>
                <td class="priority-<?php echo strtolower($task['Priority']); ?>"><?php echo $task['Priority']; ?></td>
                <td><?php echo $task['StartDate']; ?></td>
                <td><?php echo $task['EndDate']; ?></td>
                <td><?php echo $task['Progress']; ?>%</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

            <?php else: ?>
                <p>No tasks found matching your criteria.</p>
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
