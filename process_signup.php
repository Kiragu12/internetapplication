<?php
require 'ClassAutoLoad.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validate email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-danger'>";
        echo "<h4>Invalid Email Address!</h4>";
        echo "<p>Please enter a valid email address.</p>";
        echo "</div>";
        echo "<a href='signup.php' class='btn btn-secondary'>Go Back</a>";
        echo "</div>";
        exit;
    }
    
    // Hash password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Database connection
    try {
        $pdo = new PDO("mysql:host={$conf['db_host']};dbname={$conf['db_name']};charset=utf8mb4", 
                       $conf['db_user'], $conf['db_pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if user already exists
        $check_stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->execute([$email]);
        
        if ($check_stmt->rowCount() > 0) {
            echo "<div class='container mt-4'>";
            echo "<div class='alert alert-warning'>";
            echo "<h4>Email Already Registered!</h4>";
            echo "<p>This email address is already in use. Please use a different email or <a href='signin.php'>sign in</a>.</p>";
            echo "</div>";
            echo "<a href='signup.php' class='btn btn-secondary'>Try Again</a>";
            echo "</div>";
            exit;
        }
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $hashed_password]);
        
        // Send welcome email
        require_once 'plugins/PHPMailer/src/PHPMailer.php';
        require_once 'plugins/PHPMailer/src/SMTP.php';
        require_once 'plugins/PHPMailer/src/Exception.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $conf['smtp_user'];
        $mail->Password = $conf['smtp_pass'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        
        $mail->setFrom($conf['smtp_user'], 'TOL Website');
        $mail->addAddress($email, $name);
        $mail->Subject = 'Welcome to TOL Website!';
        
        // Email content
        $email_body = "Dear $name,\n\n";
        $email_body .= "Welcome to our TOL Website! We're excited to have you as a new member.\n\n";
        $email_body .= "Your account has been successfully created with the following details:\n";
        $email_body .= "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Registration Date: " . date('Y-m-d H:i:s') . "\n\n";
        $email_body .= "Thank you for joining us!\n\n";
        $email_body .= "Best regards,\n";
        $email_body .= "The TOL Team";
        
        $mail->Body = $email_body;
        
        $email_sent = $mail->send();
        
        // Success message
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4>Registration Successful!</h4>";
        echo "<p><strong>Welcome, $name!</strong> Your account has been created.</p>";
        if ($email_sent) {
            echo "<p>A welcome email has been sent to: <strong>$email</strong></p>";
        } else {
            echo "<p>Account created but email could not be sent.</p>";
        }
        echo "</div>";
        
        echo "<div class='mt-3'>";
        echo "<a href='users_list.php' class='btn btn-primary'>View All Users</a> ";
        echo "<a href='signup.php' class='btn btn-success'>Add Another User</a> ";
        echo "<a href='index.php' class='btn btn-secondary'>Back to Home</a>";
        echo "</div>";
        echo "</div>";
        
    } catch (PDOException $e) {
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-danger'>";
        echo "<h4>Database Error</h4>";
        echo "<p>Sorry, there was an error creating your account: " . $e->getMessage() . "</p>";
        echo "</div>";
        echo "<a href='signup.php' class='btn btn-secondary'>Try Again</a>";
        echo "</div>";
    }
    
} else {
    echo "<div class='container mt-4'>";
    echo "<div class='alert alert-warning'>";
    echo "<h4>Invalid Request</h4>";
    echo "<p>Please use the signup form to create an account.</p>";
    echo "</div>";
    echo "<a href='signup.php' class='btn btn-primary'>Go to Signup</a>";
    echo "</div>";
}
?>
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            echo "<div class='container mt-4'>";
            echo "<div class='alert alert-warning'>";
            echo "<h4>Email Already Exists!</h4>";
            echo "<p>An account with email <strong>{$email}</strong> already exists.</p>";
            echo "</div>";
            echo "<a href='signup.php' class='btn btn-secondary'>Go Back</a> ";
            echo "<a href='signin.php' class='btn btn-primary'>Sign In Instead</a>";
            echo "</div>";
            exit;
        }
        
        // Insert user into database
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $hashed_password]);
        
        $user_id = $pdo->lastInsertId();
        
    } catch (PDOException $e) {
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-danger'>";
        echo "<h4>Database Error!</h4>";
        echo "<p>Failed to save user: " . $e->getMessage() . "</p>";
        echo "</div>";
        echo "<a href='signup.php' class='btn btn-secondary'>Go Back</a>";
        echo "</div>";
        exit;
    }
    
   
    $mailCnt = [
        'name_from' => $conf['site_name'],
        'mail_from' => $conf['smtp_user'],
        'name_to' => $name,
        'mail_to' => $email,
        'subject' => 'Welcome to ' . $conf['site_name'] . ' - Account Verification',
        'body' => "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;'>Welcome to ICS 2.2 Account Verification</h2>
            <p>Hello <strong>{$name}</strong>,</p>
            <p>You registered an account on ICS 2.2!</p>
            <p>In order to use this account you need to <a href='#' style='color: #007bff; text-decoration: none;'>Click Here</a> to complete the registration process.</p>
            <br>
            <p style='margin-top: 30px;'>
                Regards,<br>
                <strong>Student Admin</strong><br>
                ICS 2.2
            </p>
        </div>
        "
    ];
    
    // Send welcome email
    try {
        $ObjSendMail->Send_Mail($conf, $mailCnt);
        
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-success'>";
        echo "<h4>🎉 Account Created Successfully!</h4>";
        echo "<p>Welcome email sent to <strong>{$email}</strong></p>";
        echo "<p>Hello <strong>{$name}</strong>, please check your inbox for verification instructions.</p>";
        echo "</div>";
        echo "<a href='signin.php' class='btn btn-primary'>Go to Sign In</a> ";
        echo "<a href='index.php' class='btn btn-secondary'>Back to Home</a>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div class='container mt-4'>";
        echo "<div class='alert alert-warning'>";
        echo "<h4>Account Processing Complete!</h4>";
        echo "<p>However, welcome email failed to send to <strong>{$email}</strong></p>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
        echo "</div>";
        echo "<a href='signin.php' class='btn btn-primary'>Go to Sign In</a> ";
        echo "<a href='signup.php' class='btn btn-secondary'>Try Again</a>";
        echo "</div>";
    }
    
} else {
    // Redirect if not POST request
    header('Location: signup.php');
    exit;
}
?>
