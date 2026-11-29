<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Video Games Database</title>
    <style>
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

<?php
// Connect to the MySQL database.
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all video game records.
$sql = "SELECT * FROM video_games ORDER BY game_id";
$result = $conn->query($sql);

// Display the records in an HTML table.
if ($result === false) {
    echo "Error retrieving records: " . $conn->error;
} elseif ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Game ID</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Release Year</th>
            <th>Developer</th>
            <th>Price</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["game_id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["genre"]) . "</td>";
        echo "<td>" . $row["release_year"] . "</td>";
        echo "<td>" . htmlspecialchars($row["developer"]) . "</td>";
        echo "<td>$" . number_format($row["price"], 2) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No video game records found.";
}

$conn->close();
?>

</body>
</html>
