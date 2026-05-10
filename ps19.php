<!DOCTYPE html>
<html>
<head>
    <title>PHP String Operations</title>
</head>
<body>

<h2>String Operations</h2>

<form method="post">
    Enter a string: <input type="text" name="inputString" required>
    <br><br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if (isset($_POST['submit'])) {

    $str = $_POST['inputString'];

    echo "<h3>Original String: $str</h3>";

    // a) Uppercase
    echo "a) Uppercase: " . strtoupper($str) . "<br>";

    // b) Lowercase
    echo "b) Lowercase: " . strtolower($str) . "<br>";

    // c) First character uppercase
    echo "c) First character uppercase: " . ucfirst($str) . "<br>";

    // d) First letter of each word uppercase
    echo "d) First letter of all words uppercase: " . ucwords($str) . "<br>";

    // e) Remove leading zeroes
    echo "e) Remove leading zeroes: " . ltrim($str, "0") . "<br>";

    // f) Reverse string
    echo "f1) Reverse string: " . strrev($str) . "<br>";

    // Length of string
    echo "f2) Length of string: " . strlen($str) . "<br>";

    // Substring (example: first 5 characters)
    echo "f3) Substring (first 5 chars): " . substr($str, 0, 5) . "<br>";
}
?>

</body>
</html>