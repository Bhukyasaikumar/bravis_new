<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bravis Movies</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">bravis<span>.in</span></div>
    <ul class="nav-links">
      <li><a href="movies.php">Home</a></li>
      <li><a href="aboutus.html">About Us</a></li>
      <li><a href="login.php">Admin Login</a></li>
    </ul>
  </nav>
  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search movie name...">
    <button onclick="searchMovie()">Search</button>
  </div>
  <section class="movie-gallery">
    <?php
    $result = $conn->query("SELECT * FROM movies ORDER BY id DESC");
    while ($row = $result->fetch_assoc()) {
      $title = htmlspecialchars($row['title']);
      $language = htmlspecialchars($row['language']);
      $poster = htmlspecialchars($row['poster']);
      $filename = strtolower(str_replace(' ', '', $title)) . ".html";
      echo "<div class='movie-card'>
        <img src='$poster' alt='$title Poster' />
        <h2>$title</h2>
        <p class='movie-language'>$language</p>
        <a href='$filename' class='watch-btn'>▶ Watch Now</a>
      </div>";
    }
    ?>
  </section>
  <script>
    function searchMovie() {
      const input = document.getElementById("searchInput").value.toLowerCase().trim();
      const cards = document.querySelectorAll(".movie-card");
      let found = false;
      cards.forEach(card => {
        const title = card.querySelector("h2").innerText.toLowerCase();
        if (title.includes(input)) {
          card.style.display = "block";
          found = true;
        } else {
          card.style.display = "none";
        }
      });
      if (!found) alert("Movie not found! Please try again.");
    }
  </script>
</body>
</html>
