<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
</head>
<body>

<h2>User Feedback Form</h2>

<form method="POST" action="">
    Name: <input type="text" name="name" required><br><br>
    
    Feedback:<br>
    <textarea name="feedback" rows="5" cols="30" required></textarea><br><br>
    
    <input type="submit" name="submit" value="Submit">
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['name'];
    $feedback = $_POST['feedback'];

    // Set timezone
    date_default_timezone_set("Asia/Kolkata");

    $date = date("d-m-Y");
    $time = date("h:i:s A");

    echo "<h3>Feedback Submitted</h3>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Feedback: " . htmlspecialchars($feedback) . "<br>";
    echo "Date: " . $date . "<br>";
    echo "Time: " . $time . "<br>";
}
?>

</body>
</html>