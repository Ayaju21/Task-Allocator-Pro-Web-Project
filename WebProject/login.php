<?php
include 'protected/db.php.inc';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

   
    $stmt = $pdo->prepare('SELECT * FROM usersaccounts WHERE Username = :username AND Password = :password');
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        $userId = $user['UsersID'];

        $roleStmt = $pdo->prepare('SELECT role FROM users WHERE UsersID = :user_id');
        $roleStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $roleStmt->execute();
        
       
        $role = $roleStmt->fetchColumn();
        $_SESSION['role'] = $role;

        header('Location: index.php');  
        exit;
    } else {
        $_SESSION['error'] = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogIn</title>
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
                        <a href="profile.php"> <img src="uploads/users.jpg" alt="User Photo" class="user-photo"></a>
                        <a href="profile.php"><?php echo $_SESSION['username']; ?></a>
                    </div>

                   
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'manager'): ?>
                        <a href="add.php">Add Project Task Description</a>
                        <a href="allocate.php">Allocate Team Leader to Project</a>
                        <a href="task_search.php">Task Search</a>
                       
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'project_leader'): ?>
                        <a href="task.php">Task Creation Description</a>
                        <a href="assign.php">Assign Team Members to Tasks</a> 
                        <a href="task_search.php">Task Search</a>
                        
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'team_member'): ?>
                        <a href="accept.php" class="nav-link <?php echo ($newTasks > 0) ? 'highlight' : ''; ?>">Assignments</a>
                        <a href="search.php">Search and Update Task Progress</a> 
                        <a href="task_search.php">Task Search</a>
                      

                    <?php endif; ?>

                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Sign-up</a>
                    
                <?php endif; ?>
            </div>
        </header>

        <div class="main-container">
            <nav class="nav">
                
            </nav>
            <main class="main">
                <form method="post">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <input type="submit" value="Login">
                </form>
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <?php if (isset($_SESSION['error'])) : ?>
                    <div class="error">
                        <?php echo $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                    </div>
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
