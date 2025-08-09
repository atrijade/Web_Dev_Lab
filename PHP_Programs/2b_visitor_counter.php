<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f0f8ff;
            text-align: center;
        }
        .counter-container { 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 50px auto;
        }
        .counter-display { 
            font-size: 48px; 
            color: #007cba; 
            font-weight: bold; 
            margin: 20px 0;
        }
        .last-access { 
            color: #666; 
            margin-top: 20px; 
            font-style: italic;
        }
    </style>
</head>
<body>
    <?php
    $counter_file = 'visitor_count.txt';
    $last_access_file = 'last_access.txt';
    
    // Initialize counter if file doesn't exist
    if (!file_exists($counter_file)) {
        file_put_contents($counter_file, '0');
    }
    
    // Read current count
    $count = (int)file_get_contents($counter_file);
    
    // Increment counter
    $count++;
    
    // Save new count
    file_put_contents($counter_file, $count);
    
    // Update last access time
    $current_time = date('Y-m-d H:i:s');
    file_put_contents($last_access_file, $current_time);
    
    // Get last access time (previous visit)
    $last_access = file_exists($last_access_file) ? file_get_contents($last_access_file) : 'First visit';
    ?>
    
    <div class="counter-container">
        <h2>🌐 Website Visitor Counter</h2>
        
        <div class="counter-display">
            <?php echo number_format($count); ?>
        </div>
        
        <p><strong>Total Visitors</strong></p>
        
        <div class="last-access">
            <p><strong>Current Visit:</strong> <?php echo $current_time; ?></p>
            <p><strong>Last Access:</strong> <?php echo $last_access; ?></p>
        </div>
        
        <p style="color: #28a745; margin-top: 20px;">
            Thank you for visiting our website! 🎉
        </p>
    </div>
</body>
</html>
