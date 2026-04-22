<?php
include 'protected/db.php.inc'; 
session_start();


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}


if (isset($_GET['task_id'])) {
    $task_id = $_GET['task_id'];

   
    $query_task = 'SELECT * FROM tasks WHERE TaskID = :task_id';
    $stmt_task = $pdo->prepare($query_task);
    $stmt_task->bindParam(':task_id', $task_id, PDO::PARAM_INT);
    $stmt_task->execute();
    $task = $stmt_task->fetch(PDO::FETCH_ASSOC);
} else {
  
    header("Location: task.php");
    exit;
}

$query_members = 'SELECT UsersID, Name FROM users WHERE role = "team_member"';
$stmt_members = $pdo->prepare($query_members);
$stmt_members->execute();
$members = $stmt_members->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['assign_members'])) {
    if (!isset($_POST['assigned_member'], $_POST['role'], $_POST['contribution'])) {
        $error = "Missing required data.";
    } else {
        $assigned_members = $_POST['assigned_member']; 
        $roles = $_POST['role']; 
        $contributions = $_POST['contribution']; 

        if (array_sum($contributions) != 100) {
            $error = "Total contribution percentage must equal 100%.";
        } elseif (empty($assigned_members) || empty($roles) || empty($contributions)) {
            $error = "All fields are required.";
        } else {
            try {
          
                foreach ($assigned_members as $key => $member_id) {
                    $role = $roles[$key];
                    $contribution = $contributions[$key];

                    $query_update = 'UPDATE tasks 
                                     SET UsersID = :member_id, 
                                         Role = :role, 
                                         ContributionPercentage = :contribution 
                                     WHERE TaskID = :task_id';
                    $stmt_update = $pdo->prepare($query_update);
                    $stmt_update->bindParam(':member_id', $member_id, PDO::PARAM_INT);
                    $stmt_update->bindParam(':role', $role, PDO::PARAM_STR);
                    $stmt_update->bindParam(':contribution', $contribution, PDO::PARAM_INT);
                    $stmt_update->bindParam(':task_id', $task_id, PDO::PARAM_INT);
                    $stmt_update->execute();
                }


            $success  = "Team member successfully assigned to Task ID: $task_id.";
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
}



$message = isset($success_message) ? $success_message : (isset($error_message) ? $error_message : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Team Members to Task</title>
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
            <a href="task.php">Task Creation Description</a>
            <a href="assign.php">Assign Team Members to Tasks</a> 
            <a href="task_search.php">Task Search</a>
           
        </nav>

        <main class="main">
        <h1>Assign Team Members to Task: <?= $task['TaskName']; ?></h1>
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="success-message"><?php echo $success; ?></div>
                <?php endif; ?>


                <form method="POST">
    <div class="form-group">
        <label for="task_id">Task ID</label>
        <input type="text" id="task_id" name="task_id" value="<?= $task['TaskID']; ?>" readonly>
    </div>
    <div class="form-group">
        <label for="task_name">Task Name</label>
        <input type="text" id="task_name" name="task_name" value="<?= $task['TaskName']; ?>" readonly>
    </div>
    <div class="form-group">
        <label for="start_date">Start Date</label>
        <input type="date" id="start_date" name="start_date" value="<?= date('Y-m-d'); ?>" min="<?= $task['StartDate']; ?>" required>
    </div>

 
    <div class="team-member-group">
        <div class="form-group">
            <label for="assigned_member">Team Member</label>
            <select name="assigned_member[]" id="assigned_member" required>
                <option value="">Select a Team Member</option>
                <?php foreach ($members as $member) { ?>
                    <option value="<?= $member['UsersID']; ?>"><?= $member['Name']; ?></option>

                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select name="role[]" id="role" required>
                <option value="Developer">Developer</option>
                <option value="Designer">Designer</option>
                <option value="Tester">Tester</option>
                <option value="Analyst">Analyst</option>
                <option value="Support">Support</option>
            </select>
        </div>

        <div class="form-group">
            <label for="contribution">Contribution Percentage</label>
            <input type="number" name="contribution[]" id="contribution" min="0" max="100" required>
        </div>
    </div>

    <button type="submit" name="assign_members">Assign Member</button>
</form>

            <div class="buttons">
                <button class="finish-allocation" name="finish_allocation" onclick="window.location.href='task.php';">Finish Allocation</button>
                <button class="add-another" name="add_another" onclick="window.location.href='task.php';">Add Another Team Member</button>

            </div>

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
