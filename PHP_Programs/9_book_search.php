<!DOCTYPE html>
<html>
<head>
    <title>Book Search</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .search-header { text-align: center; margin-bottom: 30px; }
        .search-form { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input[type="text"], select { width: 100%; padding: 12px; border: 2px solid #e1e5e9; border-radius: 8px; font-size: 16px; }
        input[type="submit"] { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { opacity: 0.9; }
        .results-section { margin-top: 30px; }
        .book-card { background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .book-title { color: #007cba; font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .book-details { color: #666; line-height: 1.6; }
        .message { padding: 15px; border-radius: 8px; margin: 15px 0; }
        .success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        .info { background: #d1ecf1; color: #0c5460; border-left: 5px solid #17a2b8; }
        .no-results { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="search-header">
            <h2>🔍 Library Book Search</h2>
            <p style="color: #666;">Search for books by title in our library database</p>
        </div>
        
        <div class="search-form">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="search_type">Search Type:</label>
                    <select id="search_type" name="search_type">
                        <option value="title">Search by Title</option>
                        <option value="author">Search by Author</option>
                        <option value="accession">Search by Accession Number</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="search_term">Search Term:</label>
                    <input type="text" id="search_term" name="search_term" 
                           placeholder="Enter book title, author name, or accession number" required>
                </div>
                
                <div style="text-align: center;">
                    <input type="submit" value="🔍 Search Books">
                </div>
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
                
                $search_type = $_POST['search_type'];
                $search_term = trim($_POST['search_term']);
                
                if (empty($search_term)) {
                    throw new Exception("Please enter a search term!");
                }
                
                // Build query based on search type
                $sql = "";
                $search_param = "%" . $search_term . "%";
                
                switch($search_type) {
                    case 'title':
                        $sql = "SELECT * FROM books WHERE title LIKE ? ORDER BY title";
                        break;
                    case 'author':
                        $sql = "SELECT * FROM books WHERE authors LIKE ? ORDER BY title";
                        break;
                    case 'accession':
                        $sql = "SELECT * FROM books WHERE accession_number LIKE ? ORDER BY accession_number";
                        break;
                }
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $search_param);
                $stmt->execute();
                $result = $stmt->get_result();
                
                echo "<div class='results-section'>";
                
                if ($result->num_rows > 0) {
                    echo "<div class='message success'>";
                    echo "✅ Found " . $result->num_rows . " book(s) matching your search for \"" . htmlspecialchars($search_term) . "\"";
                    echo "</div>";
                    
                    echo "<h3>📚 Search Results:</h3>";
                    
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='book-card'>";
                        echo "<div class='book-title'>📖 " . htmlspecialchars($row['title']) . "</div>";
                        echo "<div class='book-details'>";
                        echo "<strong>🔢 Accession Number:</strong> " . htmlspecialchars($row['accession_number']) . "<br>";
                        echo "<strong>👥 Authors:</strong> " . htmlspecialchars($row['authors']) . "<br>";
                        
                        if (!empty($row['edition'])) {
                            echo "<strong>📝 Edition:</strong> " . htmlspecialchars($row['edition']) . "<br>";
                        }
                        
                        if (!empty($row['publication'])) {
                            echo "<strong>🏢 Publication:</strong> " . htmlspecialchars($row['publication']) . "<br>";
                        }
                        
                        echo "<strong>📅 Added:</strong> " . date('M j, Y', strtotime($row['created_at']));
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<div class='no-results'>";
                    echo "<h3>😔 No Results Found</h3>";
                    echo "<p>No books found matching \"" . htmlspecialchars($search_term) . "\"</p>";
                    echo "<p>Try searching with different keywords or check the spelling.</p>";
                    echo "</div>";
                }
                
                echo "</div>";
                $stmt->close();
                
            } catch (Exception $e) {
                echo "<div class='message error'>❌ Error: " . $e->getMessage() . "</div>";
                
                if (strpos($e->getMessage(), "doesn't exist") !== false) {
                    echo "<div class='message info'>";
                    echo "ℹ️ <strong>Setup Required:</strong><br>";
                    echo "1. Please run <a href='8_book_entry.php' style='color: #007cba;'>Book Entry</a> first to create the books table<br>";
                    echo "2. Add some books to the database<br>";
                    echo "3. Then try searching again";
                    echo "</div>";
                }
            } finally {
                if (isset($conn)) {
                    $conn->close();
                }
            }
        }
        ?>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
            <a href="8_book_entry.php" style="color: #28a745; text-decoration: none; margin-right: 20px;">
                ➕ Add New Book
            </a>
            <a href="7_database_query.php" style="color: #007cba; text-decoration: none;">
                📊 View All Records
            </a>
        </div>
    </div>
</body>
</html>
