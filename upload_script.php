<?php
include 'auth.php';
include 'db.php';

$title = $_POST['title'];
$language = $_POST['language'];
$description = $_POST['description'];

$posterName = $_FILES['poster']['name'];
$posterTmp = $_FILES['poster']['tmp_name'];
$posterPath = 'images/' . basename($posterName);
move_uploaded_file($posterTmp, $posterPath);

$videoName = $_FILES['movie_file']['name'];
$videoTmp = $_FILES['movie_file']['tmp_name'];
$videoPath = 'uploads/' . basename($videoName);
move_uploaded_file($videoTmp, $videoPath);

$stmt = $conn->prepare("INSERT INTO movies (title, language, description, poster, video_path) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $title, $language, $description, $posterPath, $videoPath);
$stmt->execute();
$stmt->close();

$filename = strtolower(str_replace(' ', '', $title)) . ".html";
$page = fopen($filename, "w");
$content = "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>$title - Watch Now</title>
  <link rel='stylesheet' href='movie.css'>
</head>
<body>
  <nav class='navbar'>
    <div class='logo'>bravis<span>.in</span></div>
    <ul class='nav-links'>
      <li><a href='movies.php'>Home</a></li>
      <li><a href='aboutus.html'>About Us</a></li>
    </ul>
  </nav>
  <h1 class='movie-title'>$title</h1>
  <div class='title-section'>
    <img src='$posterPath' alt='$title Poster' class='centered-poster'/>
    <p class='movie-language'>$language</p>
    <p class='movie-description'><em>*$title*</em> - $description</p>
  </div>
  <div class='download-container'>
    <a href='$videoPath' class='download-btn' download>⬇ Download Movie</a>
  </div>
  <div class='movie-video'>
    <video src='$videoPath' width='100%' height='450' controls></video>
  </div>
</body>
</html>";
fwrite($page, $content);
fclose($page);

header("Location: movies.php");
exit();
?>