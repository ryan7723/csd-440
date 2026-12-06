<?php
// Name: Ryan Barber
// Assignment: 9.2
// Purpose: Add new video game records to the database.

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve and validate the submitted values.
    $title = trim($_POST["title"]);
    $genre = trim($_POST["genre"]);
    $release_year = filter_var($_POST["release_year"], FILTER_VALIDATE_INT);
    $developer = trim($_POST["developer"]);
    $price = filter_var($_POST["price"], FILTER_VALIDATE_FLOAT);

    if ($title === "" || $genre === "" || $developer === "" ||
        strlen($title) > 100 || strlen($genre) > 50 ||
        strlen($developer) > 100 ||
        $release_year === false || $release_year < 1950 ||
        $release_year > 2100 || $price === false ||
        $price < 0 || $price > 9999.99) {

        $message = "Please enter valid information in all fields.";

    } else {

        // Connect to the MySQL database.
        $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Insert the new video game record.
        $sql = "INSERT INTO video_games
                (title, genre, release_year, developer, price)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssisd",
            $title,
            $genre,
            $release_year,
            $developer,
            $price
        );

        if ($stmt->execute()) {
            $message = "Video game added successfully.";
        } else {
            $message = "Error adding video game.";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Video Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            padding: 5px;
        }

        input[type="submit"] {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Add a Video Game</h1>

<form method="post">

    <label for="title">Game Title:</label>
    <input type="text" id="title" name="title" maxlength="100" required>

    <label for="genre">Genre:</label>
    <input type="text" id="genre" name="genre" maxlength="50" required>

    <label for="release_year">Release Year:</label>
    <input type="number" id="release_year" name="release_year"
           min="1950" max="2100" required>

    <label for="developer">Developer:</label>
    <input type="text" id="developer" name="developer" maxlength="100" required>

    <label for="price">Price:</label>
    <input type="number" id="price" name="price"
           min="0" max="9999.99" step="0.01" required>

    <br>

    <input type="submit" value="Add Video Game">

</form>

<?php if ($message !== ""): ?>

    <p><?= htmlspecialchars($message) ?></p>

<?php endif; ?>

<p><a href="RyanIndex.php">Return to Home</a></p>
<p><a href="RyanQueryTable.php">View All Video Games</a></p>

</body>
</html>