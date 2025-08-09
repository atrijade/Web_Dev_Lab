<!DOCTYPE html>
<html>
<head>
    <title>Insert User Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f0f8ff; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input[type="text"], input[type="number"], input[type="email"] { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        input[type="submit"] { background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; width: 100%; }
        input[type="submit"]:hover { background: #218838; }
        .message { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>👤 Add New User</h2>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "web_lab";
            
            try {
                $conn = new mysqli($servername, $username, $password, $dbname);
                
                if ($conn->connect_error) {
                    throw new Exception("Connection failed: " . $conn->connect_error);
                }
                
                // Create table if it doesn't exist
                $create_table = "CREATE TABLE IF NOT EXISTS users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    age INT NOT NULL,
                    email VARCHAR(100),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                $conn->query($create_table);
                
                // Get form data
                $name = $_POST['name'];
                $age = $_POST['age'];
                $email = $_POST['email'];
                
                // Validate data
                if (empty($name) || empty($age)) {
                    throw new Exception("Name and Age are required fields!");
                }
                
                if ($age < 1 || $age > 120) {
                    throw new Exception("Please enter a valid age between 1 and 120!");
                }
                
                // Insert data
                $stmt = $conn->prepare("INSERT INTO users (name, age, email) VALUES (?, ?, ?)");
                $stmt->bind_param("sis", $name, $age, $email);
                
                if ($stmt->execute()) {
                    echo "<div class='message success'>✅ User added successfully! User ID: " . $conn->insert_id . "</div>";
                } else {
                    throw new Exception("Error inserting data: " . $stmt->error);
                }
                
                $stmt->close();
                
            } catch (Exception $e) {
                echo "<div class='message error'>❌ " . $e->getMessage() . "</div>";
            } finally {
                if (isset($conn)) {
                    $conn->close();
                }
            }
        }
        ?>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" required placeholder="Enter full name">
            </div>
            
            <div class="form-group">
                <label for="age">Age *</label>
                <input type="number" id="age" name="age" required min="1" max="120" placeholder="Enter age">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter email (optional)">
            </div>
            
            <input type="submit" value="Add User">
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="5_database_display.php" style="color: #007cba; text-decoration: none;">
                📊 View All Users
            </a>
        </div>
    </div>
</body>
</html>
