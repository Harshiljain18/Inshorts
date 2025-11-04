<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: /news_app/login.html");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'php_project');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $_POST["image"];
    $headline = $_POST["headline"];
    $news = $_POST["news"];
    $category = $_POST["category"];

    $stmt = $conn->prepare("INSERT INTO news (image, headline, news, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $image, $headline, $news, $category);
    $stmt->execute();
    $stmt->close();
}

// Fetch all unique categories for the dropdown
$categoryResult = $conn->query("SELECT DISTINCT category FROM news");

// Filter by category if selected
$selectedCategory = isset($_GET['filter']) ? $_GET['filter'] : '';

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
    .navbar .ml-auto {
      display: flex;
      align-items: center;
    }
    .navbar select {
      min-width: 150px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="/inshorts/writers.php">Inshorts</a>

  <div class="ml-auto text-white">
    <strong><?php echo htmlspecialchars(trim($_SESSION['name'])); ?></strong>
    <a href="/inshorts/logout.php" class="btn btn-sm btn-outline-light ml-3">Logout</a>
  </div>

  <form method="GET" action="/inshorts/writers.php" class="form-inline ml-3">
    <label class="text-white mr-2">Filter:</label>
    <select name="filter" class="form-control" onchange="this.form.submit()">
      <option value="">All</option>
      <?php
      if ($categoryResult->num_rows > 0) {
          while ($cat = $categoryResult->fetch_assoc()) {
              $selected = ($cat['category'] == $selectedCategory) ? 'selected' : '';
              echo "<option value='" . htmlspecialchars($cat['category']) . "' $selected>" . htmlspecialchars($cat['category']) . "</option>";
          }
      }
      ?>
    </select>
  </form>
</nav>

<div class="container mt-4">
  <div class="card mb-4 p-3">
    <h4>Add News</h4>
    <form method="POST" action="/inshorts/writers.php">
      <div class="form-group">
        <label>Image URL</label>
        <input type="text" name="image" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Headline</label>
        <input type="text" name="headline" class="form-control" required>
      </div>
      <div class="form-group">
        <label>News Summary</label>
        <textarea name="news" class="form-control" rows="3" required></textarea>
      </div>
      <div class="form-group">
        <label>Category</label>
        <input type="text" name="category" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Submit News</button>
    </form>
  </div>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      echo '<div class="news-card">';
      echo '<div class="img-col">';
      echo '<img src="' . htmlspecialchars($row["image"]) . '" class="news-img" alt="news image">';
      echo '</div>';
      echo '<div class="content-col">';
      echo '<h5 class="news-title">' . htmlspecialchars($row["headline"]) . '</h5>';
      echo '<p>Category: ' . htmlspecialchars($row["category"]) . '</p>';
      echo '<p class="news-summary">' . htmlspecialchars($row["news"]) . '</p>';
      echo '<div>';
      echo '<a href="/inshorts/edit_news.php?id=' . $row["id"] . '" class="btn btn-sm btn-warning mr-2">Edit</a>';
      echo '<a href="/inshorts/delete_news.php?id=' . $row["id"] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">Delete</a>';
      echo '</div>';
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
