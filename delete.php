<?php
include "config.php";

if (!isset($_GET['id'])) {
    die("No ID provided. <a href='view.php'>Back</a>");
}
$id = (int)$_GET['id'];

$sql = "DELETE FROM patient WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    echo "✅ Patient deleted successfully!<br>";
    echo "<a href='view.php'>Back to Patients</a>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
