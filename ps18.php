<!DOCTYPE html>
<html>
<head>
    <title>Search Roll Number</title>
</head>
<body>

<form method="post">
    Enter Roll Number to Search: 
    <input type="text" name="roll">
    <input type="submit" value="Search">
</form>

<?php
if (isset($_POST['roll'])) {

    // Array of student roll numbers
    $rollNumbers = array(101, 102, 103, 104, 105);

    // Get user input
    $search = $_POST['roll'];

    // Search in array
    if (in_array($search, $rollNumbers)) {
        echo "<h3>Roll number $search found in the list.</h3>";
    } else {
        echo "<h3>Roll number $search not found.</h3>";
    }
}
?>

</body>
</html>