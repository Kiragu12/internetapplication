<?php
require 'ClassAutoLoad.php';

$ObjLayout->header($conf);
$ObjLayout->navbar($conf);
?>

<div class="container mt-4">
    <h2>All Registered Users</h2>
    <p>Here are all the users who have signed up, listed in alphabetical order:</p>
    
    <?php
    try {
        // Connect to database
        $pdo = new PDO("mysql:host={$conf['db_host']};dbname={$conf['db_name']}", 
                       $conf['db_user'], $conf['db_pass']);
        
        // Get all users in alphabetical order
        $stmt = $pdo->prepare("SELECT name, email, created_at FROM users ORDER BY name ASC");
        $stmt->execute();
        $users = $stmt->fetchAll();
        
        if (count($users) > 0) {
            echo "<h5>Total Users: " . count($users) . "</h5>";
            echo "<hr>";
            
            // Show users list
            echo "<ol class='list-group list-group-numbered'>";
            foreach ($users as $user) {
                echo "<li class='list-group-item'>";
                echo "<strong>" . htmlspecialchars($user['name']) . "</strong><br>";
                echo "<small>Email: " . htmlspecialchars($user['email']) . "</small><br>";
                echo "<small>Joined: " . date('F j, Y', strtotime($user['created_at'])) . "</small>";
                echo "</li>";
            }
            echo "</ol>";
            
        } else {
            echo "<div class='alert alert-info'>";
            echo "<h4>No Users Yet</h4>";
            echo "<p>No users have signed up yet. Be the first to register!</p>";
            echo "</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>";
        echo "<h4>Error</h4>";
        echo "<p>Could not load users: " . $e->getMessage() . "</p>";
        echo "</div>";
    }
    ?>
    
    <div class="mt-4">
        <a href="signup.php" class="btn btn-primary">Add New User</a>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>
</div>

<?php
$ObjLayout->footer($conf);
?>
