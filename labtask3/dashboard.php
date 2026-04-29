<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}


$showRegistrationMessage = isset($_SESSION['registration_success']) && $_SESSION['registration_success'] === true;
if ($showRegistrationMessage) {
    unset($_SESSION['registration_success']); 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .success-box {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .info-box {
            text-align: left;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .info-row {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .info-row strong {
            display: inline-block;
            width: 130px;
        }
    </style>
</head>
<body>
    <div  class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> </h2>

        <?php
       
        if (isset($_COOKIE["username"])) {
            echo "<p>Welcome back, " . htmlspecialchars($_COOKIE["username"]) . " (from cookie)</p>";
        }
        
        
        if ($showRegistrationMessage && isset($_SESSION['registered_user'])) {
            echo '<div class="success-box">';
            echo '<strong> Registration Successful!</strong><br>';
            echo 'Your account has been created successfully.';
            echo '</div>';
        }
        ?>

        <p>This is your private dashboard. Only logged-in users can see this.</p>
        
        <?php
        
        if (isset($_SESSION['registered_user']) && $_SESSION['username'] == $_SESSION['registered_user']['username']):
        ?>
        <div class="info-box">
            <h3>Your Registration Details:</h3>
            <div class="info-row"><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['fullname']); ?></div>
            <div class="info-row"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['email']); ?></div>
            <div class="info-row"><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['username']); ?></div>
            <div class="info-row"><strong>Age:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['age']); ?></div>
            <div class="info-row"><strong>Gender:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['gender']); ?></div>
            <div class="info-row"><strong>Course:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['course']); ?></div>
            <div class="info-row"><strong>Registered on:</strong> <?php echo htmlspecialchars($_SESSION['registered_user']['registered_at']); ?></div>
        </div>
        <?php endif; ?>
        
        <a href="logout.php"><button>Logout</button></a>
    </div>
</body>
</html>