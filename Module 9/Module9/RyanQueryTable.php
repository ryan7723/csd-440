<?php
// Name: Ryan Barber
// Course :CSD-440
// Assignment: 9.2
// Purpose: Display all video game records (revision after receuing feedback about usage of 'echo')

// Connect to the MySQL database.
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all video game records.
$sql = "SELECT * FROM video_games ORDER BY game_id";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Video Games Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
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

<h1>Video Games Database</h1>

<?php if ($result === false): ?>

    <p>Error retrieving records.</p>

<?php elseif ($result->num_rows > 0): ?>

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

    <p>No video game records found.</p>

<?php endif; ?>

<p><a href="RyanIndex.php">Return to Home</a></p>

</body>
</html>