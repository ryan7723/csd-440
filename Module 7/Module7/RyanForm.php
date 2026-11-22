<?php
/*
Ryan Barber
CSD-440 Assignment 7.2
11/22/2026

Purpose: Creates a user registration form that collects
seven fields of information and submits them for
PHP validation and processing.
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration Form</title>
</head>
<body>
    <h1>User Registration Form</h1>

    <form action="RyanResponse.php" method="post">

        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName">
        <br><br>

        <label for="lastName">Last Name:</label>
        <input type="text" id="lastName" name="lastName">
        <br><br>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email">
        <br><br>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age">
        <br><br>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob">
        <br><br>

        <label for="color">Favorite Color:</label>
        <input type="color" id="color" name="color">
        <br><br>

        <label for="newsletter">Subscribe to Newsletter:</label>
        <select id="newsletter" name="newsletter">
            <option value="">Select an option</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
        </select>
        <br><br>

        <button type="submit">Register</button>

    </form>
</body>
</html>
