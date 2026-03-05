<?php
include "config.php";


if (!isset($_GET['id'])) {
    die("No ID provided. <a href='view.php'>Back</a>");
}
$id = (int)$_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM patient WHERE id=$id");
if (!$res || mysqli_num_rows($res) === 0) {
    die("Patient not found. <a href='view.php'>Back</a>");
}
$row = mysqli_fetch_assoc($res);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $number   = $_POST['number'];
    $service  = $_POST['service'];

    $sql = "UPDATE patient SET 
            name='$name', email='$email', password='$password', number='$number', service='$service'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "✅ Patient updated successfully!<br>";
        echo "<a href='view.php'>Back to Patients</a>";
        exit;
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Patient</title>
</head>
<body>
  <h2 style="text-align:center;">Edit Patient</h2>
  <form method="post" style="width:400px; margin:20px auto;">
    <label>Name</label>
    <input type="text" name="name" value="<?=
      htmlspecialchars($row['name']); ?>" required><br><br>

    <label>Email</label>
    <input type="email" name="email" value="<?=
      htmlspecialchars($row['email']); ?>" required><br><br>

    <label>Password</label>
    <input type="text" name="password" value="<?=
      htmlspecialchars($row['password']); ?>" required><br><br>

    <label>Number</label>
    <input type="text" name="number" value="<?=
      htmlspecialchars($row['number']); ?>" required><br><br>

    <label>Service</label>
    <input type="text" name="service" value="<?=
      htmlspecialchars($row['service']); ?>" required><br><br>

    <input type="submit" name="update" value="Update Patient">
  </form>
  <p style="text-align:center;"><a href="view.php">Back to Patients</a></p>
</body>
</html>
