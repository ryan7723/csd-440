<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Populate Video Games Table</title>
</head>
<body>

<h1>Populate Video Games Table</h1>

<?php
// Connect to the MySQL database.
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert video game records into the table.
$sql = "INSERT INTO video_games
    (title, genre, release_year, developer, price)
    VALUES
    ('The Legend of Zelda: Ocarina of Time Remake', 'Action Adventure', 2026, 'Nintendo', 59.99),
    ('Red Dead Redemption 2', 'Action Adventure', 2018, 'Rockstar Games', 59.99),
    ('Resident Evil 4 Remake', 'Survival Horror', 2023, 'Capcom', 39.99),
    ('Elden Ring', 'Action RPG', 2022, 'FromSoftware', 59.99),
    ('Marvel Tokon: Fighting Souls', 'Fighting', 2026, 'Arc System Works', 69.99),
    ('Devil May Cry 5', 'Action', 2019, 'Capcom', 29.99),
    ('DOOM Eternal', 'First Person Shooter', 2020, 'id Software', 39.99),
    ('Bloodborne', 'Action RPG', 2015, 'FromSoftware', 19.99),
    ('Grand Theft Auto VI', 'Action Adventure', 2026, 'Rockstar Games', 69.99),
    ('The Blood of Dawnwalker', 'Action RPG', 2026, 'Rebel Wolves', 69.99)";

if ($conn->query($sql) === TRUE) {
    echo "Video game records inserted successfully.";
} else {
    echo "Error inserting records: " . $conn->error;
}

$conn->close();
?>

</body>
</html>