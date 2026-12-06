<?php
// Ryan Barber
// Course: CSD-440
// Assignment: 9.2
// Purpose: Search video game records using user input.

$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Connect to the MYSQL database.
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Search for matching video game titles.
    $title = "%" . trim($_POST["title"]) . "%";

    $sql = "SELECT * FROM video_games WHERE title LIKE ? ORDER BY game_id";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Video Games</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #dddddd;
        }
    </style>
</head>
<body>

<h1>Search Video Games</h1>

<form method="post">
    <label for="title">Game Title:</label>
    <input type="text" id="title" name="title" required>
    <input type="submit" value="Search">
</form>

<?php if ($result !== null): ?>

    <?php if ($result->num_rows > 0): ?>

        <table>
            <tr>
                <th>Game ID</th>
                <th>Title</th>
                <th>Genre</th>
                <th>Release Year</th>
                <th>Developer</th>
                <th>Price</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?= $row["game_id"] ?></td>
                    <td><?= htmlspecialchars($row["title"]) ?></td>
                    <td><?= htmlspecialchars($row["genre"]) ?></td>
                    <td><?= $row["release_year"] ?></td>
                    <td><?= htmlspecialchars($row["developer"]) ?></td>
                    <td>$<?= number_format($row["price"], 2) ?></td>
                </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p>No matching video games found.</p>

    <?php endif; ?>

<?php endif; ?>

<p><a href="RyanIndex.php">Return to Home</a></p>

</body>
</html>