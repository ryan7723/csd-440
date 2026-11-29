<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop Video Games Table</title>
</head>
<body>

<h1>Drop Video Games Table</h1>

<?php
// Connect to the MySQL database.
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete the video_games table.
$sql = "DROP TABLE IF EXISTS video_games";

if ($conn->query($sql) === TRUE) {
    echo "Video games table dropped successfully.";
} else {
    echo "Error dropping table: " . $conn->error;
}

$conn->close();
?>

</body>
</html>

