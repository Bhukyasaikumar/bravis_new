<?php
include 'auth.php';
include 'db.php';

if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);

  $stmt = $conn->prepare("SELECT title, poster FROM movies WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->bind_result($title, $posterPath);
  $stmt->fetch();
  $stmt->close();

  if ($posterPath && file_exists($posterPath)) {
    unlink($posterPath);
  }

  $filename = strtolower(str_replace(' ', '', $title)) . ".html";
  if (file_exists($filename)) {
    unlink($filename);
  }

  $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();

  header("Location: manage.php");
  exit();
}

$result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Movies - Admin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #111;
      color: #fff;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      background: #1f1f1f;
      padding: 20px;
      border-radius: 8px;
    }
    h2 {
      text-align: center;
      color: #ffcc00;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #333;
      text-align: left;
    }
    th {
      background-color: #222;
    }
    tr:hover {
      background-color: #2a2a2a;
    }
    .btn {
      padding: 6px 12px;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      background-color: #dc3545;
    }
    .btn:hover {
      background-color: #c82333;
    }
    .back-link {
      display: block;
      margin-top: 20px;
      text-align: center;
    }
    .back-link a {
      color: #00c3ff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Manage Uploaded Movies</h2>
    <table>
      <tr>
        <th>Poster</th>
        <th>Title</th>
        <th>Language</th>
        <th>Action</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $title = htmlspecialchars($row['title']);
        $language = htmlspecialchars($row['language']);
        $poster = htmlspecialchars($row['poster']);
        echo "<tr>
                <td><img src='$poster' width='70'></td>
                <td>$title</td>
                <td>$language</td>
                <td><a class='btn' href='manage.php?delete=$id' onclick=\"return confirm('Are you sure you want to delete $title?')\">Delete</a></td>
              </tr>";
      } ?>
    </table>
    <div class="back-link">
      <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
