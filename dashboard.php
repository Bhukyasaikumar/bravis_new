<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Bravis</title>
  <link rel="stylesheet" href="style.css" />
  <style>
  body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: linear-gradient(145deg, #0f172a, #1e293b);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .dashboard-card {
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    width: 100%;
    max-width: 420px;
    text-align: center;
    animation: fadeIn 0.5s ease-in-out;
  }

  .dashboard-card h2 {
    margin-bottom: 30px;
    color: #1e293b;
    font-size: 24px;
  }

  .admin-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 14px;
    margin: 10px 0;
    font-size: 16px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    background-color: #2563eb; /* blue-600 */
    color: white;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.1s ease;
  }

  .admin-btn:hover {
    background-color: #1d4ed8; /* blue-700 */
    transform: scale(1.02);
  }

  .logout-btn {
    background-color: #ef4444; /* red-500 */
  }

  .logout-btn:hover {
    background-color: #dc2626; /* red-600 */
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

  <div class="dashboard-card">
    <h2>Admin Dashboard</h2>

    <a href="upload.php" class="admin-btn">Upload Movie</a>
    <a href="manage.php" class="admin-btn">Manage Movies</a>
    <a href="logout.php" class="admin-btn logout-btn">Logout</a>
  </div>

</body>
</html>
