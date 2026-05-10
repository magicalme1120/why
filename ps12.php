<?php
// Set timezone (important for correct time display)
date_default_timezone_set("Asia/Kolkata");

// Get current date and time
$currentDate = date("l, d M Y");   // Example: Wednesday, 29 Apr 2026
$currentTime = date("h:i:s A");    // Example: 10:45:30 AM
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            text-align: center;
            padding-top: 100px;
        }
        .dashboard {
            background: white;
            padding: 30px;
            margin: auto;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
        }
        .datetime {
            margin-top: 20px;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <h1>Welcome to Your Dashboard</h1>
    
    <div class="datetime">
        <p><strong>Date:</strong> <?php echo $currentDate; ?></p>
        <p><strong>Time:</strong> <?php echo $currentTime; ?></p>
    </div>
</div>

</body>
</html>