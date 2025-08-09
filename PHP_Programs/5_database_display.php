<!DOCTYPE html>
<html>
<head>
    <title>Database Contents</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007cba; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .error { color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; }
        .success { color: green; background: #e6ffe6; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Database Table Contents</h2>
        
        <?php
        // Database configuration
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "web_lab";
        
        try {
            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            
            // Check connection
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
            
            echo "<div class='success'>✅ Connected to database successfully!</div>";
            
            // Create sample table if it doesn't exist
            $create_table = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                age INT NOT NULL,
                email VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if ($conn->query($create_table) === TRUE) {
                // Insert sample data if table is empty
                $count_result = $conn->query("SELECT COUNT(*) as count FROM users");
                $count_row = $count_result->fetch_assoc();
                
                if ($count_row['count'] == 0) {
                    $sample_data = "INSERT INTO users (name, age, email) VALUES 
                        ('John Doe', 25, 'john@example.com'),
                        ('Jane Smith', 30, 'jane@example.com'),
                        ('Bob Johnson', 35, 'bob@example.com'),
                        ('Alice Brown', 28, 'alice@example.com')";
                    $conn->query($sample_data);
                    echo "<div class='success'>📝 Sample data inserted!</div>";
                }
            }
            
            // Fetch and display data
            $sql = "SELECT * FROM users ORDER BY created_at DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                echo "<h3>Users Table Contents:</h3>";
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Created At</th></tr>";
                
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . $row["age"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                    echo "<td>" . $row["created_at"] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
                
                echo "<p><strong>Total Records:</strong> " . $result->num_rows . "</p>";
            } else {
                echo "<div class='error'>No records found in the database.</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
            echo "<div style='margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px;'>";
            echo "<h4>Setup Instructions:</h4>";
            echo "<ol>";
            echo "<li>Install XAMPP or WAMP server</li>";
            echo "<li>Start Apache and MySQL services</li>";
            echo "<li>Create database 'web_lab' in phpMyAdmin</li>";
            echo "<li>Refresh this page</li>";
            echo "</ol>";
            echo "</div>";
        } finally {
            if (isset($conn)) {
                $conn->close();
            }
        }
        ?>
        
        <div style="margin-top: 30px; text-align: center; color: #666;">
            <p>🔄 <a href="<?php echo $_SERVER['PHP_SELF']; ?>" style="text-decoration: none; color: #007cba;">Refresh Page</a> to see latest data</p>
        </div>
    </div>
</body>
</html>
