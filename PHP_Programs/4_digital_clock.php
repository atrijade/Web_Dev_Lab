<!DOCTYPE html>
<html>
<head>
    <title>Digital Clock</title>
    <style>
        body { 
            font-family: 'Courier New', monospace; 
            margin: 0; 
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .clock-container { 
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .digital-clock { 
            font-size: 48px; 
            color: #fff;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin: 20px 0;
            letter-spacing: 2px;
        }
        .date-display {
            font-size: 24px;
            color: #f0f0f0;
            margin: 15px 0;
        }
        .server-info {
            font-size: 16px;
            color: #ddd;
            margin-top: 20px;
        }
        .refresh-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 16px;
        }
        .refresh-btn:hover {
            background: #218838;
        }
    </style>
    <script>
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            const dateString = now.toLocaleDateString();
            
            document.getElementById('current-time').innerHTML = timeString;
            document.getElementById('current-date').innerHTML = dateString;
        }
        
        // Update clock every second
        setInterval(updateClock, 1000);
        
        // Update immediately when page loads
        window.onload = updateClock;
        
        function refreshPage() {
            location.reload();
        }
    </script>
</head>
<body>
    <?php
    $server_time = date('Y-m-d H:i:s');
    $timezone = date_default_timezone_get();
    $day_name = date('l');
    ?>
    
    <div class="clock-container">
        <h2 style="color: white; margin-bottom: 30px;">🕐 Server Digital Clock</h2>
        
        <div class="digital-clock" id="current-time">
            <?php echo date('H:i:s'); ?>
        </div>
        
        <div class="date-display" id="current-date">
            <?php echo date('F j, Y'); ?>
        </div>
        
        <div class="date-display">
            <?php echo $day_name; ?>
        </div>
        
        <div class="server-info">
            <p><strong>Server Time:</strong> <?php echo $server_time; ?></p>
            <p><strong>Timezone:</strong> <?php echo $timezone; ?></p>
            <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_NAME']; ?></p>
        </div>
        
        <button class="refresh-btn" onclick="refreshPage()">
            🔄 Refresh Server Time
        </button>
        
        <div style="color: #ccc; margin-top: 20px; font-size: 14px;">
            <p>⚡ Clock updates automatically every second</p>
            <p>🌐 Displaying server time in real-time</p>
        </div>
    </div>
</body>
</html>
