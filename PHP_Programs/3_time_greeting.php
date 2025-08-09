<!DOCTYPE html>
<html>
<head>
    <title>Time-based Greeting & Webmaster Status</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: linear-gradient(45deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
            min-height: 100vh;
        }
        .container { 
            max-width: 600px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        .greeting { 
            text-align: center; 
            color: #333; 
            margin-bottom: 30px;
        }
        .time-info { 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 8px; 
            margin: 20px 0;
        }
        .webmaster-status { 
            background: #e9ecef; 
            padding: 15px; 
            border-radius: 8px; 
            text-align: center;
        }
        .online { color: #28a745; font-weight: bold; }
        .offline { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <?php
    $current_hour = date('H');
    $current_time = date('Y-m-d H:i:s');
    $day_of_week = date('l');
    
    // Determine greeting based on time
    if ($current_hour >= 5 && $current_hour < 12) {
        $greeting = "🌅 Good Morning!";
        $message = "Hope you have a wonderful day ahead!";
    } elseif ($current_hour >= 12 && $current_hour < 17) {
        $greeting = "☀️ Good Afternoon!";
        $message = "Hope your day is going well!";
    } elseif ($current_hour >= 17 && $current_hour < 21) {
        $greeting = "🌆 Good Evening!";
        $message = "Time to relax and unwind!";
    } else {
        $greeting = "🌙 Good Night!";
        $message = "Working late? Don't forget to rest!";
    }
    
    // Check if webmaster is online (simulate based on time and day)
    $is_webmaster_online = false;
    
    // Assume webmaster is online during business hours (9 AM - 6 PM) on weekdays
    if (in_array($day_of_week, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])) {
        if ($current_hour >= 9 && $current_hour <= 18) {
            $is_webmaster_online = true;
        }
    }
    
    // Also check if it's a reasonable hour on weekends (10 AM - 4 PM)
    if (in_array($day_of_week, ['Saturday', 'Sunday'])) {
        if ($current_hour >= 10 && $current_hour <= 16) {
            $is_webmaster_online = true;
        }
    }
    ?>
    
    <div class="container">
        <div class="greeting">
            <h1><?php echo $greeting; ?></h1>
            <p style="font-size: 18px; color: #666;"><?php echo $message; ?></p>
        </div>
        
        <div class="time-info">
            <h3>Server Time Information</h3>
            <p><strong>Current Date & Time:</strong> <?php echo $current_time; ?></p>
            <p><strong>Day of Week:</strong> <?php echo $day_of_week; ?></p>
            <p><strong>Server Timezone:</strong> <?php echo date_default_timezone_get(); ?></p>
        </div>
        
        <div class="webmaster-status">
            <h3>Webmaster Status</h3>
            <?php if ($is_webmaster_online): ?>
                <p class="online">🟢 Webmaster is Currently ONLINE</p>
                <p>The webmaster is available during business hours for support.</p>
            <?php else: ?>
                <p class="offline">🔴 Webmaster is Currently OFFLINE</p>
                <p>The webmaster is available Monday-Friday (9 AM - 6 PM) and weekends (10 AM - 4 PM).</p>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px; color: #666;">
            <p>Welcome to our website! Page last accessed: <?php echo $current_time; ?></p>
        </div>
    </div>
</body>
</html>
