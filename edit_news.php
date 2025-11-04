<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: /inshorts/php_project.php");
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'php_project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get news ID from query
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle update submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $image = $_POST["image"];
    $headline = $_POST["headline"];
    $news = $_POST["news"];
    $category = $_POST["category"];

    $stmt = $conn->prepare("UPDATE news SET image = ?, headline = ?, news = ?, category = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $image, $headline, $news, $category, $id);
    $stmt->execute();
    $stmt->close();

    // Redirect to main page with absolute path
    header("Location: /inshorts/writers.php");
    exit;
}

// Fetch existing news data
$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$newsItem = $result->fetch_assoc();
$stmt->close();

if (!$newsItem) {
    echo "News item not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit News</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit News</h2>
    <form method="POST" action="/inshorts/edit_news.php?id=<?php echo $id; ?>">
        <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image" class="form-control" value="<?php echo htmlspecialchars($newsItem['image']); ?>" required>
        </div>
        <div class="form-group">
            <label>Headline</label>
            <input type="text" name="headline" class="form-control" value="<?php echo htmlspecialchars($newsItem['headline']); ?>" required>
        </div>
        <div class="form-group">
            <label>News Summary</label>
            <textarea name="news" class="form-control" rows="3" required><?php echo htmlspecialchars($newsItem['news']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($newsItem['category']); ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/news_app/index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
