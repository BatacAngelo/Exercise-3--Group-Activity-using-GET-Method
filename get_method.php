<!DOCTYPE html>
<html>
<head>
    <title>PHP GET Method Example</title>
</head>
<body>

<h2>PHP GET Method Example</h2>

<form action="get_example.php" method="get">
    <label for="name">Enter your name:</label>
    <input type="text" name="name" id="name" required><br><br>

    <label for="age">Enter your age:</label>
    <input type="number" name="age" id="age" required><br><br>

    <input type="submit" value="Submit">
</form>

<?php
if (isset($_GET['name']) && isset($_GET['age'])) {
    $name = htmlspecialchars($_GET['name']);
    $age = htmlspecialchars($_GET['age']);

    echo "<h3>Result:</h3>";
    echo "Hello, <strong>$name</strong>! You are <strong>$age</strong> years old.";
}
?>

</body>
</html>
