<?php
require_once 'db.php';

$sql = "SELECT id, title, genre, price, release_date, created_at
        FROM games ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Games</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    h1 { margin-bottom: 12px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { text-align: left; background: #f3f3f3; }
    tr:nth-child(even) { background: #fafafa; }
  </style>
</head>
<body>
  <h1>Games</h1>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Title</th><th>Genre</th>
        <th>Price</th><th>Release Date</th><th>Created</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['genre']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['release_date']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6">No data found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>