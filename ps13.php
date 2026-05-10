<!DOCTYPE html>
<html>
<head>
    <title>Project Competition Registration</title>
</head>
<body>

<h2>Project Competition Registration Form</h2>

<form method="post" action="">
    <label>Full Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>College Name:</label><br>
    <input type="text" name="college" required><br><br>

    <label>Project Title:</label><br>
    <input type="text" name="project" required><br><br>

    <label>Category:</label><br>
    <select name="category">
        <option value="Software">Software</option>
        <option value="Hardware">Hardware</option>
        <option value="Research">Research</option>
    </select><br><br>

    <input type="submit" name="submit" value="Register">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $college = $_POST['college'];
    $project = $_POST['project'];
    $category = $_POST['category'];

    echo "<h3>Registration Details</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "College: " . $college . "<br>";
    echo "Project Title: " . $project . "<br>";
    echo "Category: " . $category . "<br>";
}
?>

</body>
</html>