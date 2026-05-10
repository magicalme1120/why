<!DOCTYPE html>
<html>
<head>
    <title>Student Marks</title>
</head>
<body>

<h2>Enter Student Details</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    
    Marks:<br>
    Subject 1: <input type="number" name="m1" required><br>
    Subject 2: <input type="number" name="m2" required><br>
    Subject 3: <input type="number" name="m3" required><br><br>
    
    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get name
    $name = $_POST['name'];

    // String functions
    $name_upper = strtoupper($name);
    $name_length = strlen($name);

    // Store marks in array
    $marks = array($_POST['m1'], $_POST['m2'], $_POST['m3']);

    // Calculate total
    $total = array_sum($marks);

    // Calculate average
    $average = $total / count($marks);

    echo "<h3>Student Details</h3>";
    echo "Original Name: $name <br>";
    echo "Uppercase Name: $name_upper <br>";
    echo "Name Length: $name_length <br><br>";

    echo "Marks: " . implode(", ", $marks) . "<br>";
    echo "Total Marks: $total <br>";
    echo "Average Marks: $average <br>";
}
?>

</body>
</html>