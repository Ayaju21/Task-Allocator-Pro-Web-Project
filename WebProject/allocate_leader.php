<?php
include 'protected/db.php.inc'; 
session_start();


if (isset($_GET['project_id'])) {
    $projectID = $_GET['project_id'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM addproject WHERE ProjectID = :projectID");
        $stmt->execute([':projectID' => $projectID]);
        $project = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$project) {
            die("Project not found");
        }

      
        $stmt = $pdo->query("SELECT UsersID, Name FROM users WHERE role = 'project_leader'");
        $teamLeaders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Error fetching project details: " . $e->getMessage());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       
        $teamLeaderID = $_POST['team_leader'] ?? '';

        if (empty($teamLeaderID)) {
            $error = "Team leader selection is mandatory.";
        } else {
          
            try {
                $updateSQL = "UPDATE addproject SET UsersID = :UsersID WHERE ProjectID = :ProjectID";
$stmt = $pdo->prepare($updateSQL);
$stmt->execute([':UsersID' => $teamLeaderID, ':ProjectID' => $projectID]);

                $success = "Team Leader successfully allocated to Project $projectID.";
            } catch (PDOException $e) {
                $error = "Error allocating team leader: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allocate Team Leader</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                <a href="add.php">Add Project Task Description</a>
                <a href="allocate.php">Allocate Team Leader to Project</a>
                <a href="task_search.php">Task Search</a>
                    
            </nav>

            <main class="main">
                <h1>Allocate Team Leader to Project</h1>

                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="success-message"><?php echo $success; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <fieldset>
                        <legend>Project Details</legend>
                        <p><strong>Project ID:</strong> <?php echo $project['ProjectID']; ?></p>
                        <p><strong>Project Title:</strong> <?php echo $project['ProjectTitle']; ?></p>
                        <p><strong>Project Description:</strong> <?php echo $project['ProjectDescription']; ?></p>
                        <p><strong>Customer Name:</strong> <?php echo $project['CustomerName']; ?></p>
                        <p><strong>Total Budget:</strong> <?php echo $project['TotalBudget']; ?></p>
                        <p><strong>Start Date:</strong> <?php echo $project['StartDate']; ?></p>
                        <p><strong>End Date:</strong> <?php echo $project['EndDate']; ?></p>
                    </fieldset>
                    <br><br>
                    <fieldset>
                        <legend>Select Team Leader</legend>
                        <select name="team_leader" required>
                            <option value="">Select a Team Leader</option>
                            <?php foreach ($teamLeaders as $leader): ?>
                                <option value="<?php echo $leader['UsersID']; ?>">
                                    <?php echo $leader['Name']; ?> - <?php echo $leader['UsersID']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>
                    <br><br>

                    <div class="supporting-documents">
                        <h3>Supporting Documents:</h3>
                        <ul>
                            <li><a href="uploads/" target="_blank"><i class="fa fa-file-pdf"></i> PDF</a></li>
                            <li><a href="uploads/" target="_blank"><i class="fa fa-file-word"></i> DOCX</a></li>
                            <li><a href="uploads/" target="_blank"><i class="fa fa-image"></i> Images</a></li>
                        </ul>
                    </div>
                    <br>
                    <button type="submit">Confirm Allocation</button>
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
</body>
</html>

