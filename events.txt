<!DOCTYPE html>
<html>
<head>
    <title>Fox Day Events</title>
</head>
<body>

<header>
    <h1>Fox Day Events</h1>
    <p><a href="index.html">Home</a> | <a href="register.html">Register</a></p>
</header>

<main>
<?php
$events = [
    [
        "title" => "Mystery Destination Bus Ride",
        "time" => "10:00 AM",
        "location" => "Campus Front Lawn",
        "description" => "Hop on the bus and find out where the fox leads you!"
    ],
    [
        "title" => "Fox Day Picnic & Lemonade",
        "time" => "12:00 PM",
        "location" => "Lakeside Park",
        "description" => "Relax with snacks, lemonade, and sunshine."
    ],
    [
        "title" => "Campus Clue Hunt: Find the Fox",
        "time" => "2:00 PM",
        "location" => "All Around Campus",
        "description" => "Solve clues and track down the hidden fox statue."
    ],
    [
        "title" => "Fox Ears Photo Booth",
        "time" => "3:30 PM",
        "location" => "Campus Center",
        "description" => "Take silly pictures with fox ears and props!"
    ]
];

foreach ($events as $event) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";
    echo "<h2>" . $event['title'] . "</h2>";
    echo "<p><strong>Time:</strong> " . $event['time'] . "</p>";
    echo "<p><strong>Location:</strong> " . $event['location'] . "</p>";
    echo "<p>" . $event['description'] . "</p>";
    echo "</div>";
}
?>
</main>

<footer>
    <p>Enjoy Fox Day!</p>
</footer>

</body>
</html>
