<!DOCTYPE html>
<html>
<head>
    <title>Book Information System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f7fa; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; border: 2px solid #e1e5e9; border-radius: 8px; font-size: 16px; }
        textarea { height: 80px; resize: vertical; }
        input[type="submit"] { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; width: 100%; }
        input[type="submit"]:hover { opacity: 0.9; }
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📚 Book Information Entry</h2>
        <p style="color: #666; margin-bottom: 30px;">Enter the book details below to add to the library database.</p>
        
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
                
                // Create books table if it doesn't exist
                $create_table = "CREATE TABLE IF NOT EXISTS books (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    accession_number VARCHAR(50) UNIQUE NOT NULL,
                    title VARCHAR(200) NOT NULL,
                    authors VARCHAR(300) NOT NULL,
                    edition VARCHAR(50),
                    publication VARCHAR(200),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                
                if (!$conn->query($create_table)) {
                    throw new Exception("Error creating table: " . $conn->error);
                }
                
                // Get form data
                $accession_number = trim($_POST['accession_number']);
                $title = trim($_POST['title']);
                $authors = trim($_POST['authors']);
                $edition = trim($_POST['edition']);
                $publication = trim($_POST['publication']);
                
                // Validate required fields
                if (empty($accession_number) || empty($title) || empty($authors)) {
                    throw new Exception("Accession Number, Title, and Authors are required fields!");
                }
                
                // Check if accession number already exists
                $check_stmt = $conn->prepare("SELECT id FROM books WHERE accession_number = ?");
                $check_stmt->bind_param("s", $accession_number);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
                
                if ($check_result->num_rows > 0) {
                    throw new Exception("A book with this accession number already exists!");
                }
                $check_stmt->close();
                
                // Insert book data
                $stmt = $conn->prepare("INSERT INTO books (accession_number, title, authors, edition, publication) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $accession_number, $title, $authors, $edition, $publication);
                
                if ($stmt->execute()) {
                    echo "<div class='message success'>";
                    echo "✅ <strong>Book added successfully!</strong><br>";
                    echo "📖 <strong>Title:</strong> " . htmlspecialchars($title) . "<br>";
                    echo "🔢 <strong>Accession Number:</strong> " . htmlspecialchars($accession_number) . "<br>";
                    echo "👥 <strong>Authors:</strong> " . htmlspecialchars($authors);
                    echo "</div>";
                } else {
                    throw new Exception("Error inserting book: " . $stmt->error);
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
                <label for="accession_number">📋 Accession Number *</label>
                <input type="text" id="accession_number" name="accession_number" required 
                       placeholder="e.g., LIB2025001" maxlength="50">
            </div>
            
            <div class="form-group">
                <label for="title">📖 Book Title *</label>
                <input type="text" id="title" name="title" required 
                       placeholder="Enter book title" maxlength="200">
            </div>
            
            <div class="form-group">
                <label for="authors">👥 Authors *</label>
                <textarea id="authors" name="authors" required 
                          placeholder="Enter author names (comma separated for multiple authors)"></textarea>
            </div>
            
            <div class="form-group">
                <label for="edition">📝 Edition</label>
                <input type="text" id="edition" name="edition" 
                       placeholder="e.g., 1st Edition, 2nd Edition" maxlength="50">
            </div>
            
            <div class="form-group">
                <label for="publication">🏢 Publication</label>
                <input type="text" id="publication" name="publication" 
                       placeholder="Publisher name and year" maxlength="200">
            </div>
            
            <input type="submit" value="📚 Add Book to Library">
        </form>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="9_book_search.php" style="color: #007cba; text-decoration: none; margin-right: 20px;">
                🔍 Search Books
            </a>
            <a href="7_database_query.php" style="color: #28a745; text-decoration: none;">
                📊 View Database
            </a>
        </div>
    </div>
</body>
</html>
