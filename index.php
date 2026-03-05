<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PRMS</title>
  <style>
    body { text-align: center; background-color: #d8e8f3; padding: 30px; }
    #form_1 { display: none; }
    input, select { margin-bottom: 15px; padding: 15px; width: 250px; }
    label { display: block; margin-top: 10px; font-weight: bold; }
  </style>
  <script>
    window.onload = function() {
      setTimeout(function() {
        document.getElementById("form_1").style.display = "block";
      }, 1000);
    };
  </script>
</head>
<body>
  <h1>👩‍⚕️ Welcome to Patient Record Management System</h1>
  <p>Please wait a moment...</p>

  <div id="form_1">
    <h2>📋 Basic info</h2>
    <form action="add.php" method="POST">
      <label for="name">Name</label>
      <input type="text" name="name" required>

      <label for="email">Email</label>
      <input type="email" name="email" required>

      <label for="password">Password</label>
      <input type="password" name="password" required>

      <label for="number">Number</label>
      <input type="text" name="number" required>

      <label for="service">📋 Choose service</label>
      <select name="service" required>
        <option value="add">➕ Add patient</option>
        <option value="edit">✏️ Edit info</option>
        <option value="delete">🗑️ Delete</option>
        <option value="view">🔎 View</option>
      </select><br><br>

      <input type="submit" value="Submit">
    </form>
  </div>

  <p style="margin-top:20px;">
    Or, <a href="view.php">View all patients</a>
  </p>
</body>
</html>
