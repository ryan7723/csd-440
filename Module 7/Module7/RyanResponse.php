<?php
/*
Ryan Barber
CSD-440 Assignment 7.2
11/22/2026

Purpose: Processes submitted registration data,
validates user input, and displays either the
submitted information or appropriate error messages.
*/

// Verify that the form was submitted using POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Error: Please submit the registration form.");
}

// Retrieve and remove extra spaces from form data.
$firstName = trim($_POST["firstName"] ?? "");
$lastName = trim($_POST["lastName"] ?? "");
$email = trim($_POST["email"] ?? "");
$age = trim($_POST["age"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$color = trim($_POST["color"] ?? "");
$newsletter = trim($_POST["newsletter"] ?? "");

$errors = [];

// Verify that all seven fields are populated.
if ($firstName === "" || $lastName === "" ||
    $email === "" || $age === "" ||
    $dob === "" || $color === "" ||
    $newsletter === "") {
    $errors[] = "All fields must be completed.";
}

// Validate the entered information.
if ($firstName !== "" && !preg_match("/^[a-zA-Z '-]+$/", $firstName)) {
    $errors[] = "Please enter a valid first name.";
}

if ($lastName !== "" && !preg_match("/^[a-zA-Z '-]+$/", $lastName)) {
    $errors[] = "Please enter a valid last name.";
}

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if ($age !== "" && filter_var($age, FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1, "max_range" => 120]]) === false) {
    $errors[] = "Please enter an age between 1 and 120.";
}

$date = DateTime::createFromFormat("!Y-m-d", $dob);
if ($dob !== "" && (!$date || $date->format("Y-m-d") !== $dob ||
    $date > new DateTime("today"))) {
    $errors[] = "Please enter a valid date of birth.";
}

if ($color !== "" && !preg_match("/^#[0-9a-fA-F]{6}$/", $color)) {
    $errors[] = "Please select a valid color.";
}

if ($newsletter !== "" && !in_array($newsletter, ["Yes", "No"], true)) {
    $errors[] = "Please select a valid newsletter option.";
}

// Escape submitted values before displaying them.
function safeOutput($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Results</title>
</head>
<body>
    <?php if (!empty($errors)): ?>
        <h1>Registration Error</h1>

        <?php foreach ($errors as $error): ?>
            <p><?php echo safeOutput($error); ?></p>
        <?php endforeach; ?>

        <a href="RyanForm.php">Return to Form</a>

    <?php else: ?>
        <h1>Registration Successful!</h1>
        <h2>Submitted Information</h2>

        <p>First Name: <?php echo safeOutput($firstName); ?></p>
        <p>Last Name: <?php echo safeOutput($lastName); ?></p>
        <p>Email: <?php echo safeOutput($email); ?></p>
        <p>Age: <?php echo safeOutput($age); ?></p>
        <p>Date of Birth: <?php echo safeOutput($dob); ?></p>
        <p>Favorite Color: <?php echo safeOutput($color); ?></p>
        <p>Newsletter: <?php echo safeOutput($newsletter); ?></p>

        <a href="RyanForm.php">Return to Form</a>
    <?php endif; ?>
</body>
</html>
