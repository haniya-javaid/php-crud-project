<?php
include "config.php";

$result = mysqli_query($conn, "SELECT * FROM patient ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patients</title>
  <style>
    table { border-collapse: collapse; width: 90%; margin: 20px auto; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background: #eef7ff; }
    .actions a { margin-right: 10px; }
    .top { text-align:center; margin-top:20px; }
  </style>
</head>
<body>
  <div class="top">
    <h2>Patient Records</h2>
    <a href="index.php">➕ Add new patient</a>
  </div>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Number</th><th>Service</th><th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['number']); ?></td>
        <td><?= htmlspecialchars($row['service']); ?></td>
        <td class="actions">
          <a href="edit.php?id=<?= $row['id']; ?>">✏️ Edit</a>
          <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this patient?')">🗑️ Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
