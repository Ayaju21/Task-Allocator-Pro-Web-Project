<?php
include 'protected/db.php.inc';
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

    $stmt = $pdo->prepare('SELECT * FROM usersaccounts WHERE Username = ?');
    $stmt->execute([$_SESSION['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (isset($user['ManagerID'])){
        header('Location: index.php');
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = $pdo->prepare('UPDATE users SET Name = ?, Address = ?, DateOfBirth = ?, NationalID = ?, Email = ?, Telephone = ?, role = ?,  qualification = ?, skills = ? WHERE UsersID = ?');
        $stmt->execute([$_POST['name'], $_POST['address'], $_POST['DateOfBirth'], $_POST['id_number'], $_POST['email'], $_POST['telephone'], $_POST['role'], $_POST['qualification'], $_POST['skills'], $_POST['usersID']]);
    }
    $stmt = $pdo->prepare('SELECT users.* FROM users
                           JOIN usersaccounts ON users.usersID = usersaccounts.usersID 
                           WHERE usersaccounts.username = ?');
    $stmt->execute([$_SESSION['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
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
                    <?php if (!isset($isManager)): ?>
                    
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
                <h1>Profile</h1>
                <p>Welcome to your profile page, <?php echo $_SESSION['username']; ?>.</p>
                <form method="post">
                <label for="usersID">Users ID:</label> <br>
                <input type="text" id="usersID" name="usersID" value="<?php echo $user['UsersID']; ?>" readonly> <br>

                <label for="name">Name:</label> <br>
                <input type="text" id="name" name="name" value="<?php echo $user['Name']; ?>" required> <br>
                <label for="address">Address:</label> <br>
                <input type="text" id="address" name="address" value="<?php echo $user['Address']; ?>" required> <br>


                <label for="DateOfBirth">Date of Birth:</label> <br>

                <input type="date" id="DateOfBirth" name="DateOfBirth" value="<?php echo $user['DateOfBirth']; ?>" required> <br>


                <label for="id_number">ID Number:</label> <br>
                <input type="text" id="id_number" name="id_number" value="<?php echo $user['NationalID']; ?>" required> <br>

                <label for="email">Email:</label> <br>
                <input type="email" id="email" name="email" value="<?php echo $user['Email']; ?>" required> <br>
                <label for="telephone">Telephone:</label> <br>
                <input type="tel" id="telephone" name="telephone" value="<?php echo $user['Telephone']; ?>" required> <br>


                <label for="cc_number">Role:</label> <br>
                <input type="text" id="role" name="role" value="<?php echo $user['role']; ?>" required> <br>
               
                <label for="qualification">Name on Credit Card:</label> <br>
                <input type="text" id="qualification" name="qualification" value="<?php echo $user['qualification']; ?>" required> <br>

                <label for="cc_bank">Skills:</label> <br>
                <input type="text" id="skills" name="skills" value="<?php echo $user['skills']; ?>" required><br>

                <input type="submit" value="Update">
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
    
</body>
</html>