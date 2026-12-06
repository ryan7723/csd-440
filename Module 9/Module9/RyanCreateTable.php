<?
// Name: Ryan Barber
// Course: CSD-440
// Assignment: 9.2
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTf-8">
        <title>Create Video Games Table</title>
    </head>
    <body>

    <h1>Create Video Games Table</h1>

    <?php
    // Connect to the MySQL database.
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Create the video_games table.
    $sql = "CREATE TABLE IF NOT EXISTS video_games (
        game_id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        genre VARCHAR(50) NOT NULL,
        release_year INT NOT NULL,
        developer VARCHAR(100) NOT NULL,
        price DECIMAL(6,2) NOT NULL
    )";

    if ($conn->query($sql) === TRUE) {
        echo "Video games table created successfully.";
    } else {
        echo "Error creating table: " . $conn->error;
    }

    $conn->close();
    ?>

    </body>
</html>