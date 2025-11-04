<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'php_project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get selected category if any
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch categories for dropdown
$categoryQuery = "SELECT DISTINCT category FROM news";
$categoryResult = $conn->query($categoryQuery);

// Fetch news based on selected category
if (!empty($selectedCategory)) {
    $stmt = $conn->prepare("SELECT * FROM news WHERE category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $selectedCategory);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM news ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>News Feed</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f2f2f2;
    }
    .navbar .ml-auto {
      display: flex;
      align-items: center;
    }
    .news-card {
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 15px;
      margin-bottom: 20px;
      display: flex;
      flex-direction: row;
      height: 250px;
    }
    .news-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 8px;
    }
    .img-col {
      flex: 1;
      max-width: 35%;
      margin-right: 15px;
    }
    .content-col {
      flex: 2;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .news-title {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 10px;
    }
    .news-summary {
      font-size: 14px;
    }
    .navbar-form {
      margin-left: 20px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="#">Inshorts</a>
  
  <div class="ml-auto text-white d-flex align-items-center">
  <span><?php echo htmlspecialchars(trim($_SESSION['name'])); ?></span>
  <a href="./logout.php" class="btn btn-sm btn-outline-light ml-3">Logout</a>
  </div>


  <form method="GET" class="form-inline navbar-form">
    <select name="category" class="form-control ml-3" onchange="this.form.submit()">
      <option value="">All</option>
      <?php
      if ($categoryResult->num_rows > 0) {
          while ($catRow = $categoryResult->fetch_assoc()) {
              $cat = $catRow['category'];
              $selected = ($cat == $selectedCategory) ? 'selected' : '';
              echo "<option value='$cat' $selected>$cat</option>";
          }
      }
      ?>
    </select>
  </form>
</nav>

<div class="container mt-4">
<?php
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="news-card">';
        echo '<div class="img-col">';
        echo '<img src="' . $row["image"] . '" class="news-img" alt="news image">';
        echo '</div>';
        echo '<div class="content-col">';
        echo '<h5 class="news-title">' . htmlspecialchars($row["headline"]) . '</h5>';
        echo '<p>Category: ' . htmlspecialchars($row["category"]) . '</p>';
        echo '<p class="news-summary">' . htmlspecialchars($row["news"]) . '</p>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "<p>No news found.</p>";
}
$conn->close();
?>
</div>

</body>
</html>
