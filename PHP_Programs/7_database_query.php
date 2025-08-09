<!DOCTYPE html>
<html>
<head>
    <title>Database Query</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .search-form { background: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="submit"] { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007cba; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .message { padding: 15px; border-radius: 5px; margin: 15px 0; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        .info { background: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Database Query Interface</h2>
        
        <div class="search-form">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="query_type">Query Type:</label>
                    <select id="query_type" name="query_type">
                        <option value="all">Show All Users</option>
                        <option value="search_name">Search by Name</option>
                        <option value="search_age">Search by Age Range</option>
                        <option value="count">Count Records</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="search_term">Search Term (if applicable):</label>
                    <input type="text" id="search_term" name="search_term" placeholder="Enter search term">
                </div>
                
                <input type="submit" value="Execute Query">
            </form>
        </div>
        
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
                
                $query_type = $_POST['query_type'];
                $search_term = $_POST['search_term'];
                
                $sql = "";
                $bind_param = "";
                $param_value = "";
                
                switch($query_type) {
                    case 'all':
                        $sql = "SELECT * FROM users ORDER BY created_at DESC";
                        break;
                        
                    case 'search_name':
                        if (empty($search_term)) {
                            throw new Exception("Please enter a name to search for!");
                        }
                        $sql = "SELECT * FROM users WHERE name LIKE ? ORDER BY name";
                        $bind_param = "s";
                        $param_value = "%" . $search_term . "%";
                        break;
                        
                    case 'search_age':
                        if (empty($search_term) || !is_numeric($search_term)) {
                            throw new Exception("Please enter a valid age to search for!");
                        }
                        $sql = "SELECT * FROM users WHERE age = ? ORDER BY name";
                        $bind_param = "i";
                        $param_value = intval($search_term);
                        break;
                        
                    case 'count':
                        $sql = "SELECT COUNT(*) as total_users, AVG(age) as avg_age, MIN(age) as min_age, MAX(age) as max_age FROM users";
                        break;
                }
                
                if ($bind_param) {
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param($bind_param, $param_value);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = $conn->query($sql);
                }
                
                if ($result->num_rows > 0) {
                    if ($query_type == 'count') {
                        $row = $result->fetch_assoc();
                        echo "<div class='message info'>";
                        echo "<h3>📊 Database Statistics:</h3>";
                        echo "<p><strong>Total Users:</strong> " . $row['total_users'] . "</p>";
                        echo "<p><strong>Average Age:</strong> " . round($row['avg_age'], 1) . " years</p>";
                        echo "<p><strong>Age Range:</strong> " . $row['min_age'] . " - " . $row['max_age'] . " years</p>";
                        echo "</div>";
                    } else {
                        echo "<div class='message success'>✅ Query executed successfully! Found " . $result->num_rows . " record(s).</div>";
                        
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
                    }
                } else {
                    echo "<div class='message info'>ℹ️ No records found matching your query.</div>";
                }
                
                if (isset($stmt)) {
                    $stmt->close();
                }
                
            } catch (Exception $e) {
                echo "<div class='message error'>❌ Error: " . $e->getMessage() . "</div>";
            } finally {
                if (isset($conn)) {
                    $conn->close();
                }
            }
        }
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="6_insert_user.php" style="color: #28a745; text-decoration: none; margin-right: 20px;">➕ Add New User</a>
            <a href="5_database_display.php" style="color: #007cba; text-decoration: none;">📊 View All Users</a>
        </div>
    </div>
</body>
</html>
