<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Calculator</title>
</head>
<body>

<h2>Enter Subject Marks</h2>

<form method="post">
    Subject 1: <input type="number" name="marks[]" required><br><br>
    Subject 2: <input type="number" name="marks[]" required><br><br>
    Subject 3: <input type="number" name="marks[]" required><br><br>
    Subject 4: <input type="number" name="marks[]" required><br><br>
    Subject 5: <input type="number" name="marks[]" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit'])) {
    $marks = $_POST['marks'];

    // Calculate maximum marks
    $maxMarks = max($marks);

    // Calculate total and percentage
    $total = array_sum($marks);
    $count = count($marks);
    $percentage = $total / $count;

    echo "<h3>Results:</h3>";
    echo "Marks: " . implode(", ", $marks) . "<br>";
    echo "Maximum Marks: " . $maxMarks . "<br>";
    echo "Total Marks: " . $total . "<br>";
    echo "Percentage: " . $percentage . "%";
}
?>
</body>
</html>