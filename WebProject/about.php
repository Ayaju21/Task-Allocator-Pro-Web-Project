<?php

include 'protected/db.php.inc';
session_start();

if (isset($_SESSION['ManagerID'])) {
    $isManager = true;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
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
                <?php if (isset($_SESSION['isManager'])): ?>
                    <a href="add.php">Add Project Task Description</a>
                    <a href="allocate.php">Allocate Team Leader to Project</a>
                <?php elseif (isset($_SESSION['username'])): ?>
                    
                <?php endif; ?>
               
            </nav>
            
            <main class="main">
                <h1>About Us</h1>
                <p>Welcome to Task Allocator Pro (TAP)!</p>
<p>At TAP, we are committed to empowering teams to work efficiently and collaboratively. Designed to simplify task management, TAP enables managers to assign tasks, monitor progress, and ensure timely completion. Team members can easily view their assignments, update task statuses, and stay aligned with project goals.</p>

<h2>Our Mission</h2>
<p>To provide a robust task management solution that enhances productivity, ensures transparency, and fosters seamless collaboration among team members.</p>

<h2>Our Vision</h2>
<p>To be the go-to task management platform for small teams, recognized for our user-friendly interface, reliability, and commitment to empowering effective teamwork.</p>

<h2>Our Values</h2>
<ul>
    <li>Efficiency: Helping teams accomplish more in less time.</li>
    <li>Transparency: Promoting clear communication and accountability.</li>
    <li>Collaboration: Enabling teams to work together seamlessly.</li>
    <li>Innovation: Continuously improving and adapting to team needs.</li>
</ul>

<h2>Why Choose TAP?</h2>
<ul>
    <li>Streamlined Task Allocation: Assign tasks effortlessly and track progress in real time.</li>
    <li>Role-Specific Features: Tailored tools for managers, team leaders, and team members.</li>
    <li>Comprehensive Reporting: Gain insights into project timelines and team performance.</li>
    <li>Ease of Use: Intuitive design for users of all skill levels.</li>
</ul>

<h2>Key Features</h2>
<p>TAP offers a wide range of features, including:</p>
<ul>
    <li>Task Assignment: Quickly assign tasks to team members with deadlines and priorities.</li>
    <li>Progress Tracking: Monitor task completion and identify bottlenecks.</li>
    <li>Customizable Workflows: Adapt to your team's unique processes.</li>
    <li>Notifications: Stay updated with reminders and task status changes.</li>
</ul>

<h2>Customer Testimonials</h2>
<p><em>"TAP has transformed how we manage our projects. Its intuitive and keeps everyone on the same page."</em></p>
<p><em>"With TAP, our team collaboration has improved significantly. It's now easier to track progress and meet deadlines."</em> </p>

<h2>Join the TAP Experience</h2>
<p>Empower your team with TAP. Start managing your tasks efficiently today and experience the difference.</p>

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
