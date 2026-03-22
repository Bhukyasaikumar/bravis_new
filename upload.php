<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Movie - Bravis</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="welcome-container">
    <div class="welcome-card">
      <h2>Upload Movie</h2>
      <form action="upload_script.php" method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Movie Title" required><br><br>
        <input type="text" name="language" placeholder="Language" required><br><br>
        <textarea name="description" placeholder="Movie Description" required></textarea><br><br>
        <label>Poster Image (.jpg/.png)</label><br>
        <input type="file" name="poster" accept="image/*" required><br><br>
        <label>Movie File (.mp4)</label><br>
        <input type="file" name="movie_file" accept="video/mp4" required><br><br>
        <button type="submit">Upload Movie</button>
      </form>
      <br>
      <a href="logout.php" class="enter-button">Logout</a>
    </div>
  </div>
</body>
</html>