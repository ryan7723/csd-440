<?php
/*
Ryan Barber
CSD440
Module 10.2 Assignment
12/13/2026
Purpose: Validates submitted user information and converts the data into formatted JSON.
 */

$jsonOutput = "";
$error = "";

// Verify that the form was submitted using POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect the submitted form data.
    $fields = [
        "firstName", "lastName", "email", "phone",
        "age", "city", "state", "occupation"
    ];

    $userData = [];

    foreach ($fields as $field) {
        $value = $_POST[$field] ?? "";
        $userData[$field] = is_string($value) ? trim($value) : "";
    }

    // Validate the submitted information.
    if (in_array("", $userData, true)) {
        $error = "Please complete all eight fields.";

    } elseif (!filter_var($userData["email"], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (filter_var($userData["age"], FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1, "max_range" => 120]]) === false) {
        $error = "Please enter a valid age between 1 and 120.";

    } else {

        // Convert age to an integer.
        $userData["age"] = (int) $userData["age"];

        // Encode the submitted information into formatted JSON.
        $jsonOutput = json_encode($userData, JSON_PRETTY_PRINT);

        // Check for JSON encoding errors.
        if ($jsonOutput === false) {
            $error = "JSON encoding failed: " . json_last_error_msg();
            $jsonOutput = "";
        }
    }

} else {
    $error = "Please submit the user information form first.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSON Results</title>
    <link rel="stylesheet" href="RyanStyle.css">
</head>
<body>

<div class="container">

    <h1>JSON Results</h1>

    <!-- Display the JSON output or an error message. -->
    <?php if ($error !== ""): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php else: ?>

        <div class="success">
            Information successfully converted to JSON.
        </div>

        <h2>JSON Output</h2>

        <pre><?= htmlspecialchars($jsonOutput) ?></pre>

    <?php endif; ?>

    <a href="RyanForm.html" class="back-button">Return to Form</a>

</div>

</body>
</html>