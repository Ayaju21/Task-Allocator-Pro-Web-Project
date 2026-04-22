<?php
include 'protected/db.php.inc';
session_start();
$phase = 1;     
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["name"])) {
        $_SESSION["name"] = $_POST["name"];
        $_SESSION["address"] = $_POST["h_num"] . " " . $_POST["street"] . ", " . $_POST["city"] . ", " . $_POST["country"];
        $_SESSION["DateOfBirth"] = $_POST["DateOfBirth"];
        $_SESSION["id_number"] = $_POST["id_number"];
        $_SESSION["email"] = $_POST["email"];
        $_SESSION["telephone"] = $_POST["telephone"];
        $_SESSION["role"] = $_POST["role"];
        $_SESSION["qualification"] = $_POST["qualification"];
        $_SESSION["skills"] = $_POST["skills"];
        $phase = 2;



    } elseif (isset($_POST["username"])) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if ($_POST["password"] == $_POST["confirm_password"]) {
                $_SESSION["username"] = $_POST["username"];
                $_SESSION["password"] = $_POST["password"];
                $phase = 3;
            } else {
                echo "Passwords do not match.";
                $phase = 2;
            }
        }
    } elseif (isset($_POST["back"])) { 
        $phase = 1;
    } elseif (isset($_POST["confirm"])) {

        $stmt = $pdo->prepare("INSERT INTO users (Name, Address, DateOfBirth, NationalID, Email, Telephone,  role, qualification, skills) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION["name"], $_SESSION["address"], $_SESSION["DateOfBirth"], $_SESSION["id_number"], $_SESSION["email"], $_SESSION["telephone"], $_SESSION["role"], $_SESSION["qualification"], $_SESSION["skills"]]);
        $usersId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO usersaccounts (UsersID, Username, Password) VALUES (?, ?, ?)");
        $stmt->execute([$usersId, $_SESSION["username"], $_SESSION["password"]]);
        $usersId = $pdo->lastInsertId();
        

        $phase = 4;
    }
} else {
    $phase = 1;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="styles/form.css">
    <title>Sign-up</title>
</head>




<body>
    <?php if ($phase == 1) : ?>
        <form method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <div class="address-row">
                <div class="address-field">
                    <label for="h_num">House Number:</label>
                    <input type="text" id="h_num" name="h_num" required>
                </div>

                <div class="address-field">
                    <label for="street">Street:</label>
                    <input type="text" id="street" name="street" required>
                </div>
            </div>

            <div class="address-row">
                <div class="address-field">
                    <label for="city">City:</label>
                    <input type="text" id="city" name="city" required>
                </div>

                <div class="address-field">
                    <label for="country">Country:</label>
                    <input type="text" id="country" name="country" required>
                </div>
            </div>

            <label for="DateOfBirth">Date of Birth:</label>
            <input type="date" id="DateOfBirth" name="DateOfBirth" required><br>

            <label for="id_number">ID Number:</label>
            <input type="text" id="id_number" name="id_number" required   maxlength="10"  pattern="\d{1,10}"  title="The ID number must be 10 digits only." ><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="telephone">Telephone:</label>
            <input type="tel" id="telephone" name="telephone" required><br>

            <label for="role">Role:</label>
            <select id="role" name="role" required><br>
            
                <option value="" disabled selected>Select Role</option>
                <option value="manager">Manager</option>
                <option value="project_leader">Project Leader</option>
                <option value="team_member">Team Member</option>
            </select><br><br>

            <label for="qualification">Qualification:</label>
            <input type="text" id="qualification" name="qualification" required><br>

            <label for="skills">Skills:</label>
            <input type="text" id="skills" name="skills" required><br>



            <input type="submit" value="Proceed">
        </form>


    <?php elseif ($phase == 2) : ?>
        <form method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required pattern=".{6,13}" title="Username should be between 6-13 characters"><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required pattern=".{8,12}" title="Password should be between 8-12 characters"><br>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required pattern=".{8,12}" title="Password should be between 8-12 characters"><br>

            <input type="submit" value="Proceed to Confirmation">
        </form>
    <?php elseif ($phase == 3) : ?>
        <?php
        $username = $_SESSION['username'];
        $stmt = $pdo->prepare('SELECT * FROM usersaccounts WHERE Username = :username');
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error = "Username already exists";
            $phase = 2;  
        }
        ?>

        <?php if (isset($error)): ?>
            <form method="post">
                <div id="error">
                    <?php echo $error ?>
                </div>
                <input type="submit" value="Next">
            </form>
        <?php else: ?>
            <form method="post">
            <p>Please confirm your details:</p>
            <p>Name: <?php echo $_SESSION["name"]; ?></p>
            <p>Address: <?php echo $_SESSION["address"];?></p>
            <p>Date of Birth: <?php echo $_SESSION["DateOfBirth"]; ?></p>
            <p>ID Number: <?php echo $_SESSION["id_number"]; ?></p>
            <p>Email: <?php echo $_SESSION["email"]; ?></p>
            <p>Telephone: <?php echo $_SESSION["telephone"]; ?></p>
            <p>Role: <?php echo $_SESSION["role"]; ?></p>
            <p>Qualification: <?php echo $_SESSION["qualification"]; ?></p>
            <p>Skills: <?php echo $_SESSION["skills"]; ?></p>
            <p>Username: <?php echo $_SESSION["username"]; ?></p>
            <input type="submit" name="confirm" value="Confirm">
            <input type="submit" name="back" value="Back">
            </form>
        <?php endif; ?>
    <?php elseif ($phase == 4) : ?>
    
      <br>
        <div class="success-message">
    Thank you for registering. Your ID is <?php echo $usersId; ?>.
</div>

<br><p><a href="login.php">Return to LogIn page</a></p>
    <?php endif; ?>
</body>

</html>