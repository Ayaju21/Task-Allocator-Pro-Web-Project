<?php
include 'protected/db.php.inc';
session_start();

if (isset($_SESSION['ManagerID'])) {
    $isManager = true;
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projectID = $_POST['project_id'] ?? '';
    $projectTitle = $_POST['project_title'] ?? '';
    $projectDescription = $_POST['project_description'] ?? '';
    $customerName = $_POST['customer_name'] ?? '';
    $totalBudget = $_POST['total_budget'] ?? '';
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $documentTitles = $_POST['document_titles'] ?? [];
    $documents = $_FILES['supporting_documents'] ?? [];

    // Validation Rules
    if (empty($projectID) || !preg_match('/^[A-Z]{4}-\d{5}$/', $projectID)) {
        $errors['project_id'] = "Project ID must be in the format: 4 uppercase letters, a dash (-), and 5 digits.";
    }

    if (empty($projectTitle)) {
        $errors['project_title'] = "Project Title is required.";
    }

    if (empty($projectDescription)) {
        $errors['project_description'] = "Project Description is required.";
    }

    if (empty($customerName)) {
        $errors['customer_name'] = "Customer Name is required.";
    }

    if (empty($totalBudget) || $totalBudget <= 0) {
        $errors['total_budget'] = "Total Budget must be a positive number.";
    }

    if (empty($startDate)) {
        $errors['start_date'] = "Start Date is required.";
    }

    if (empty($endDate)) {
        $errors['end_date'] = "End Date is required.";
    } elseif ($endDate <= $startDate) {
        $errors['end_date'] = "End Date must be later than Start Date.";
    }

   
    $documentPaths = [];
    if (!empty($documents['name'][0])) {
        if (count($documents['name']) > 3) {
            $errors['supporting_documents'] = "You can upload a maximum of 3 files.";
        }

        foreach ($documents['name'] as $key => $name) {
            if ($documents['error'][$key] === UPLOAD_ERR_OK) {
                $fileSize = $documents['size'][$key];
                $fileType = pathinfo($name, PATHINFO_EXTENSION);

                if ($fileSize > 2 * 1024 * 1024) {
                    $errors['supporting_documents'] = "$name exceeds the maximum file size of 2MB.";
                }

                if (!in_array(strtolower($fileType), ['pdf', 'docx', 'png', 'jpg'])) {
                    $errors['supporting_documents'] = "$name has an invalid file type. Only PDF, DOCX, PNG, and JPG are allowed.";
                }

                if (empty($errors['supporting_documents'])) {
                    $tmpName = $documents['tmp_name'][$key];
                    $fileName = uniqid('doc_') . '_' . basename($name);
                    $uploadPath = 'uploads/' . $fileName;

                    if (move_uploaded_file($tmpName, $uploadPath)) {
                        $documentPaths[] = $uploadPath;
                    } else {
                        $errors['supporting_documents'] = "Failed to upload $name.";
                    }
                }
            }
        }
    }

    $documentTitles = array_pad($documentTitles, 3, null);
    $documentPaths = array_pad($documentPaths, 3, null);

    // Check if ProjectID already exists
    try {
        $checkSQL = "SELECT COUNT(*) FROM addproject WHERE ProjectID = :ProjectID";
        $stmt = $pdo->prepare($checkSQL);
        $stmt->execute([':ProjectID' => $projectID]);
        $exists = $stmt->fetchColumn();

        if ($exists > 0) {
            $errors['project_id'] = "The Project ID already exists. Please use a unique Project ID.";
        }
    } catch (PDOException $e) {
        $errors['database'] = "Error checking Project ID: " . $e->getMessage();
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO addproject 
                    (ProjectID, ProjectTitle, ProjectDescription, CustomerName, TotalBudget, StartDate, EndDate, 
                     Document1Title, Document1Path, Document2Title, Document2Path, Document3Title, Document3Path) 
                    VALUES 
                    (:ProjectID, :ProjectTitle, :ProjectDescription, :CustomerName, :TotalBudget, :StartDate, :EndDate, 
                     :Document1Title, :Document1Path, :Document2Title, :Document2Path, :Document3Title, :Document3Path)";
    
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':ProjectID' => $projectID,
                ':ProjectTitle' => $projectTitle,
                ':ProjectDescription' => $projectDescription,
                ':CustomerName' => $customerName,
                ':TotalBudget' => $totalBudget,
                ':StartDate' => $startDate,
                ':EndDate' => $endDate,
                ':Document1Title' => $documentTitles[0],
                ':Document1Path' => $documentPaths[0],
                ':Document2Title' => $documentTitles[1],
                ':Document2Path' => $documentPaths[1],
                ':Document3Title' => $documentTitles[2],
                ':Document3Path' => $documentPaths[2]
            ]);
    
            $success = "Project successfully added!";
            
            // Clear form inputs after success
            $_POST = [];
        } catch (PDOException $e) {
            $errors['database'] = "Error adding project: " . $e->getMessage();
        }
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project</title>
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
                       
                        <a href="project_leader_dashboard.php">Project Leader Dashboard</a>
                        <a href="task_search.php">Task Search</a>
                    
                    <?php elseif ($_SESSION['role'] == 'team_member'): ?>
                       
                        <a href="team_member_dashboard.php">Team Member Dashboard</a>
                        <a href="task_search.php">Task Search</a>
                    
                    <?php endif; ?>
                <?php endif; ?>
                
            </nav>
         
            <main class="main">
                <h1>Add Project Task Description</h1>
                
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
    <label for="project-id">Project ID:</label>
    <input type="text" id="project-id" name="project_id" required>

    <label for="project-title">Project Title:</label>
    <input type="text" id="project-title" name="project_title" required>

    <label for="project-description">Project Description:</label>
    <textarea id="project-description" name="project_description" rows="4" required></textarea>

    <label for="customer-name">Customer Name:</label>
    <input type="text" id="customer-name" name="customer_name" required>

    <label for="total-budget">Total Budget:</label>
    <input type="number" id="total-budget" name="total_budget" required>

    <label for="start-date">Start Date:</label>
    <input type="date" id="start-date" name="start_date" required>

    <label for="end-date">End Date:</label>
    <input type="date" id="end-date" name="end_date" required>

    <label for="supporting-docs">Supporting Documents:</label>
    <input type="file" id="supporting-docs" name="supporting_documents[]" multiple>

    <label for="doc-title">Document Titles:</label>
    <input type="text" id="doc-title" name="document_titles[]">


    <button type="submit">Add Project</button>
   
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
