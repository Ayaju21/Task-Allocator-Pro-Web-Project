<?php
    include 'protected/db.php.inc';
    session_start();

    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        $stmt = $pdo->prepare('SELECT * FROM usersaccounts WHERE Username = ?');
        $stmt->execute([$_SESSION['username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
       
        if (isset($user['role'])) {
            $_SESSION['role'] = $user['role'];
        }

     
        if (isset($user['ManagerID'])){
            $_SESSION['ManagerID'] = $user['ManagerID'];
            $_SESSION['isManager'] = true;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tap</title>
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
                      
                        <a href="accept.php" class="nav-link <?php echo ($newTasks > 0) ? 'highlight' : ''; ?>">Assignments</a>
                        <a href="search.php">Search and Update Task Progress</a>
                        <a href="task_search.php">Task Search</a>
                   
                    <?php endif; ?>
                <?php endif; ?>
                
            </nav>
            
            <main class="main">
                <h1>Welcome to Tap</h1>
                <p>
                    Task Allocator Pro (TAP) is a comprehensive task management system designed to streamline task allocation and monitoring for small teams.
                    With TAP, managers can effortlessly assign tasks, track progress, and evaluate task completion.
                    Team members benefit from an intuitive interface that allows them to view, update, and manage their assigned tasks.
                    TAP is built to enhance team productivity and ensure smooth communication, making it the ideal tool for small teams aiming to achieve their goals efficiently.
                    If you have any questions or need assistance, our support team is here to help. 
                    Thank you for choosing Task Allocator Pro.
                </p>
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
