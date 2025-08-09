<!DOCTYPE html>
<html>
<head>
    <title>Cookie Management</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            min-height: 100vh;
        }
        .container { 
            max-width: 600px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .cookie-form { 
            background: #f8f9fa; 
            padding: 25px; 
            border-radius: 10px; 
            margin-bottom: 30px; 
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #333; 
        }
        input[type="text"], input[type="number"], select { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #e1e5e9; 
            border-radius: 8px; 
            font-size: 16px; 
        }
        input[type="submit"] { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            color: white; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px; 
            margin-right: 10px;
        }
        input[type="submit"]:hover { 
            opacity: 0.9; 
        }
        .cookie-display { 
            background: #e9ecef; 
            padding: 20px; 
            border-radius: 10px; 
            margin: 20px 0; 
        }
        .cookie-item { 
            background: white; 
            padding: 15px; 
            margin: 10px 0; 
            border-radius: 8px; 
            border-left: 4px solid #007cba;
        }
        .message { 
            padding: 15px; 
            border-radius: 8px; 
            margin: 15px 0; 
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            border-left: 5px solid #28a745; 
        }
        .info { 
            background: #d1ecf1; 
            color: #0c5460; 
            border-left: 5px solid #17a2b8; 
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .delete-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🍪 Cookie Management System</h2>
        <p style="color: #666; margin-bottom: 30px;">Create, view, and manage cookies on this webpage.</p>
        
        <?php
        // Handle cookie operations
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['action'])) {
                $action = $_POST['action'];
                
                if ($action == 'create') {
                    $cookie_name = $_POST['cookie_name'];
                    $cookie_value = $_POST['cookie_value'];
                    $expiry_hours = $_POST['expiry_hours'];
                    
                    if (!empty($cookie_name) && !empty($cookie_value)) {
                        $expiry_time = time() + ($expiry_hours * 3600); // Convert hours to seconds
                        
                        if (setcookie($cookie_name, $cookie_value, $expiry_time, "/")) {
                            echo "<div class='message success'>";
                            echo "✅ <strong>Cookie Created Successfully!</strong><br>";
                            echo "🏷️ <strong>Name:</strong> " . htmlspecialchars($cookie_name) . "<br>";
                            echo "📝 <strong>Value:</strong> " . htmlspecialchars($cookie_value) . "<br>";
                            echo "⏰ <strong>Expires:</strong> " . date('Y-m-d H:i:s', $expiry_time) . "<br>";
                            echo "<small>Note: Refresh the page to see the new cookie in the list below.</small>";
                            echo "</div>";
                        }
                    }
                } elseif ($action == 'delete') {
                    $cookie_name = $_POST['cookie_name'];
                    if (setcookie($cookie_name, "", time() - 3600, "/")) {
                        echo "<div class='message success'>";
                        echo "🗑️ Cookie '$cookie_name' has been deleted! Refresh the page to see changes.";
                        echo "</div>";
                    }
                }
            }
        }
        ?>
        
        <!-- Create Cookie Form -->
        <div class="cookie-form">
            <h3>🆕 Create New Cookie</h3>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="hidden" name="action" value="create">
                
                <div class="form-group">
                    <label for="cookie_name">Cookie Name:</label>
                    <input type="text" id="cookie_name" name="cookie_name" 
                           placeholder="e.g., username, theme, language" required>
                </div>
                
                <div class="form-group">
                    <label for="cookie_value">Cookie Value:</label>
                    <input type="text" id="cookie_value" name="cookie_value" 
                           placeholder="e.g., john_doe, dark, english" required>
                </div>
                
                <div class="form-group">
                    <label for="expiry_hours">Expiry (Hours):</label>
                    <select id="expiry_hours" name="expiry_hours">
                        <option value="1">1 Hour</option>
                        <option value="24" selected>1 Day</option>
                        <option value="168">1 Week</option>
                        <option value="720">1 Month</option>
                        <option value="8760">1 Year</option>
                    </select>
                </div>
                
                <input type="submit" value="🍪 Create Cookie">
            </form>
        </div>
        
        <!-- Display Existing Cookies -->
        <div class="cookie-display">
            <h3>📋 Current Cookies</h3>
            
            <?php
            if (empty($_COOKIE)) {
                echo "<div class='message info'>";
                echo "ℹ️ No cookies found. Create a cookie using the form above!";
                echo "</div>";
            } else {
                echo "<p>Found " . count($_COOKIE) . " cookie(s) on this domain:</p>";
                
                foreach ($_COOKIE as $name => $value) {
                    echo "<div class='cookie-item'>";
                    echo "<div style='display: flex; justify-content: between; align-items: center;'>";
                    echo "<div style='flex-grow: 1;'>";
                    echo "<strong>🏷️ Name:</strong> " . htmlspecialchars($name) . "<br>";
                    echo "<strong>📝 Value:</strong> " . htmlspecialchars($value) . "<br>";
                    echo "<strong>📊 Size:</strong> " . strlen($value) . " characters";
                    echo "</div>";
                    echo "<div>";
                    echo "<form method='post' style='display: inline;'>";
                    echo "<input type='hidden' name='action' value='delete'>";
                    echo "<input type='hidden' name='cookie_name' value='" . htmlspecialchars($name) . "'>";
                    echo "<input type='submit' value='Delete' class='delete-btn' onclick='return confirm(\"Delete cookie: $name?\");'>";
                    echo "</form>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            }
            ?>
        </div>
        
        <!-- Cookie Information -->
        <div style="background: #fff3cd; padding: 20px; border-radius: 10px; margin-top: 20px;">
            <h4>ℹ️ Cookie Information</h4>
            <ul style="color: #856404; line-height: 1.6;">
                <li><strong>Domain:</strong> <?php echo $_SERVER['HTTP_HOST']; ?></li>
                <li><strong>Path:</strong> / (entire domain)</li>
                <li><strong>Secure:</strong> <?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'Yes' : 'No'; ?></li>
                <li><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></li>
            </ul>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <button onclick="location.reload()" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                🔄 Refresh Page
            </button>
        </div>
    </div>
</body>
</html>
