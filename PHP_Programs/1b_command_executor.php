<!DOCTYPE html>
<html>
<head>
    <title>Command Executor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-container { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        .output-container { background: #f0f0f0; padding: 15px; border-radius: 5px; border: 1px solid #ccc; }
        input[type="text"] { width: 300px; padding: 8px; margin: 5px; }
        input[type="submit"] { padding: 10px 20px; background: #007cba; color: white; border: none; border-radius: 3px; }
        pre { white-space: pre-wrap; word-wrap: break-word; }
    </style>
</head>
<body>
    <h2>UNIX Command Executor</h2>
    
    <div class="form-container">
        <form method="post">
            <label for="command">Enter Command:</label><br>
            <input type="text" name="command" id="command" placeholder="e.g., ls, pwd, date" required>
            <input type="submit" value="Execute">
        </form>
    </div>

    <?php
    if ($_POST['command']) {
        $command = $_POST['command'];
        
        // Basic security - allow only safe commands
        $allowed_commands = ['ls', 'pwd', 'date', 'whoami', 'uptime', 'df', 'ps', 'uname'];
        $cmd_parts = explode(' ', trim($command));
        $base_cmd = $cmd_parts[0];
        
        echo "<div class='output-container'>";
        echo "<h3>Command: " . htmlspecialchars($command) . "</h3>";
        
        if (in_array($base_cmd, $allowed_commands)) {
            echo "<h4>Output:</h4>";
            echo "<pre>";
            // Execute command safely
            $output = shell_exec($command . " 2>&1");
            echo htmlspecialchars($output);
            echo "</pre>";
        } else {
            echo "<p style='color: red;'>Command not allowed. Allowed commands: " . implode(', ', $allowed_commands) . "</p>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>
