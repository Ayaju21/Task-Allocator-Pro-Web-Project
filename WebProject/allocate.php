<?php
include 'protected/db.php.inc'; 
session_start();


try {
    $stmt = $pdo->query("SELECT ProjectID, ProjectTitle, StartDate, EndDate 
                         FROM addproject 
                         WHERE UsersID IS NULL 
                         ORDER BY StartDate ASC");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching projects: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allocate Team Leader to Project</title>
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
                <a href="add.php">Add Project Task Description</a>
                <a href="allocate.php">Allocate Team Leader to Project</a>
                <a href="task_search.php">Task Search</a>
                
            </nav>

            <main class="main">
                <h1>Allocate Team Leader to Project</h1>
                <?php if (!empty($projects)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Project ID</th>
                                <th>Project Title</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><?php echo $project['ProjectID']; ?></td>
                                    <td><?php echo $project['ProjectTitle']; ?></td>
                                    <td><?php echo $project['StartDate']; ?></td>
                                    <td><?php echo $project['EndDate']; ?></td>
                                    <td>
                                        <a href="allocate_leader.php?project_id=<?php echo $project['ProjectID']; ?>">Allocate Team Leader</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No unassigned projects available.</p>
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
