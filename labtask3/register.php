<?php
session_start();


$fullname = $email = $username = $age = $gender = $course = "";
$terms = false;  
$errors = [];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    
    
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'] ?? '';
    $terms = isset($_POST['terms']);  
    
    
    
    if (empty($fullname)) {
        $errors['fullname'] = "Full Name is required";
    }
    if (empty($email)) {
        $errors['email'] = "Email is required";
    }
    if (empty($username)) {
        $errors['username'] = "Username is required";
    }
    if (empty($password)) {
        $errors['password'] = "Password is required";
    }
    if (empty($confirm_password)) {
        $errors['confirm_password'] = "Confirm Password is required";
    }
    if (empty($age) && $age !== '0') {
        $errors['age'] = "Age is required";
    }
    if (empty($gender)) {
        $errors['gender'] = "Gender is required";
    }
    if (empty($course)) {
        $errors['course'] = "Course is required";
    }
    if (!$terms) {
        $errors['terms'] = "You must accept Terms & Conditions";
    }
    
    
    if (!empty($fullname) && !preg_match("/^[a-zA-Z\s]+$/", $fullname)) {
        $errors['fullname'] = "Full Name can only contain letters and spaces";
    }
    
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address";
    }
    
    
    if (!empty($username) && strlen($username) < 5) {
        $errors['username'] = "Username must be at least 5 characters long";
    }
    
    
    if (!empty($password) && strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long";
    }
    
   
    if (!empty($password) && !empty($confirm_password) && $password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }
    
   
    if (!empty($age) && ($age < 18 || !is_numeric($age))) {
        $errors['age'] = "You must be 18 years or older to register";
    }
    
 
    if (empty($errors)) {
       
        $_SESSION['registered_user'] = [
            'fullname' => $fullname,
            'email' => $email,
            'username' => $username,
            'password' => $password, 
            'age' => $age,
            'gender' => $gender,
            'course' => $course,
            'registered_at' => date('Y-m-d H:i:s')
        ];
        
      
        $_SESSION['registration_success'] = true;
        
        
        $_SESSION["username"] = $username;
        
        
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .error-message {
            color: red;
            font-size: 12px;
            display: block;
            margin-top: -5px;
            margin-bottom: 5px;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .container {
            width: 400px;
        }
        select {
            width: 95%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .radio-group {
            text-align: left;
            margin: 10px 0;
        }
        .radio-group label {
            margin-right: 15px;
        }
        .checkbox-group {
            text-align: left;
            margin: 10px 0;
        }
        hr {
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Registration</h2>
        <form method="post" action="">
            <div class="form-group">
                <input type="text" name="fullname" placeholder="Full Name" 
                       value="<?php echo htmlspecialchars($fullname); ?>">
                <?php if (isset($errors['fullname'])): ?>
                    <span class="error-message"><?php echo $errors['fullname']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" placeholder="Email Address" 
                       value="<?php echo htmlspecialchars($email); ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="error-message"><?php echo $errors['email']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <input type="text" name="username" placeholder="Username (min 5 chars)" 
                       value="<?php echo htmlspecialchars($username); ?>">
                <?php if (isset($errors['username'])): ?>
                    <span class="error-message"><?php echo $errors['username']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password (min 6 chars)">
                <?php if (isset($errors['password'])): ?>
                    <span class="error-message"><?php echo $errors['password']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Confirm Password">
                <?php if (isset($errors['confirm_password'])): ?>
                    <span class="error-message"><?php echo $errors['confirm_password']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <input type="number" name="age" placeholder="Age (must be 18+)" 
                       value="<?php echo htmlspecialchars($age); ?>">
                <?php if (isset($errors['age'])): ?>
                    <span class="error-message"><?php echo $errors['age']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="radio-group">
                <label><input type="radio" name="gender" value="Male" <?php echo ($gender == 'Male') ? 'checked' : ''; ?>> Male</label>
                <label><input type="radio" name="gender" value="Female" <?php echo ($gender == 'Female') ? 'checked' : ''; ?>> Female</label>
                <?php if (isset($errors['gender'])): ?>
                    <span class="error-message"><?php echo $errors['gender']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <select name="course">
                    <option value="">-- Select Course --</option>
                    <option value="Computer Science" <?php echo ($course == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                    <option value="Information Technology" <?php echo ($course == 'Information Technology') ? 'selected' : ''; ?>>Information Technology</option>
                    <option value="Software Engineering" <?php echo ($course == 'Software Engineering') ? 'selected' : ''; ?>>Software Engineering</option>
                    <option value="Data Science" <?php echo ($course == 'Data Science') ? 'selected' : ''; ?>>Data Science</option>
                    <option value="Cyber Security" <?php echo ($course == 'Cyber Security') ? 'selected' : ''; ?>>Cyber Security</option>
                </select>
                <?php if (isset($errors['course'])): ?>
                    <span class="error-message"><?php echo $errors['course']; ?></span>
                <?php endif; ?>
            </div>
            
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="terms" <?php echo $terms ? 'checked' : ''; ?>>
                    I agree to Terms & Conditions
                </label>
                <?php if (isset($errors['terms'])): ?>
                    <span class="error-message"><?php echo $errors['terms']; ?></span>
                <?php endif; ?>
            </div>
            
            <input type="submit" name="register" value="Register">
        </form>
        <a href="login.php">Already have an account? Login here</a>
    </div>
</body>
</html>
