<!DOCTYPE html>
<html>
<head>
    <title>User Greeting</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .container { max-width: 500px; margin: 50px auto; text-align: center; }
        .form-container { background: rgba(255, 255, 255, 0.1); padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        .greeting-container { background: rgba(255, 255, 255, 0.2); padding: 20px; border-radius: 10px; }
        input[type="text"] { width: 250px; padding: 10px; margin: 10px; border: none; border-radius: 5px; }
        input[type="submit"] { padding: 12px 25px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome User!</h2>
        
        <div class="form-container">
            <form method="post">
                <label for="username">Enter Your Name:</label><br>
                <input type="text" name="username" id="username" placeholder="Your Name" required>
                <br>
                <input type="submit" value="Greet Me">
            </form>
        </div>

        <?php
        if (isset($_POST['username']) && !empty($_POST['username'])) {
            $username = htmlspecialchars($_POST['username']);
            $hour = date('H');
            
            if ($hour < 12) {
                $greeting = "Good Morning";
            } elseif ($hour < 17) {
                $greeting = "Good Afternoon";
            } else {
                $greeting = "Good Evening";
            }
            
            echo "<div class='greeting-container'>";
            echo "<h3>🌟 $greeting, $username! 🌟</h3>";
            echo "<p>Welcome to our website!</p>";
            echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
