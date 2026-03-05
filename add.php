<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect inputs
    $name     = $_POST['name'] ;
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $number   = $_POST['number'];
    $service  = $_POST['service'];

    // Basic required check
    if ($name === '' || $email === '' || $password === '' || $number === '' || $service === '') {
        die("All fields are required. <a href='index.php'>Back</a>");
    }

    // Insert
    $sql = "INSERT INTO patient (name, email, password, number, service) 
            VALUES ('$name', '$email', '$password', '$number', '$service')";

    if (mysqli_query($conn, $sql)) {
        echo "✅ Patient added successfully!<br>";
        echo "<a href='view.php'>View Patients</a> | <a href='index.php'>Add another</a>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
