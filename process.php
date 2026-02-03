<!DOCTYPE html>
<html>
<head>
    <title>Fox Day Registration</title>
</head>
<body>

<header>
    <h1>Fox Day Registration Results</h1>
</header>

<main>
<?php
$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$event = $_POST['event'] ?? "";
$year = $_POST['year'] ?? "";
$message = $_POST['message'] ?? "";
$secret = isset($_POST['secret']) ? "Yes" : "No";

// Basic validation
if ($name == "" || $email == "" || $event == "") {
    echo "<h2>Oops! Something is missing.</h2>";
    echo "<p>Please fill out your name, email, and event.</p>";
    echo "<p><a href='register.html'>Go back to the registration page</a></p>";
} else {
    echo "<h2>Welcome to Fox Day! Your adventure is booked!</h2>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Event:</strong> $event</p>";
    echo "<p><strong>Year:</strong> $year</p>";
    echo "<p><strong>Your Message:</strong> $message</p>";
    echo "<p><strong>Secret Promise:</strong> $secret</p>";
}
?>
</main>

<footer>
    <p>Have a fantastic Fox Day!</p>
</footer>

</body>
</html>
