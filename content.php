<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT Content.*, Users.Username, Category.Category_Name
        FROM Content
        JOIN Users ON Content.User_ID = Users.User_ID
        JOIN Category ON Content.Category_ID = Category.Category_ID
        WHERE Content_ID = $id";
$result = $conn->query($sql);
$content = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title><?php echo $content['Title']; ?></title>
<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Background */
body {
    height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    text-align: Center;
    line-height: 2.0;
}

/* Header */
header {
    position: relative;
    padding: 20px;
}

/* Center Title */
.title {
    text-align: center;
    font-size: 28px;
}

/* Top Right Menu */
nav {
    position: absolute;
    top: 20px;
    right: 20px;
}

nav a {
    margin-left: 15px;
    text-decoration: none;
    color: white;
    font-weight: bold;
}

nav a:hover {
    color: #ffd700;
}

/* Main Content Center */
.main-content {
    margin-top: 80px;
    text-align: center;
}

/* Line by line spacing */
.main-content p {
    margin: 10px 0;
}</style></head>
<body>
    <h1><?php echo $content['Title']; ?></h1>
    <p>By <?php echo $content['Username']; ?> | Category: <?php echo $content['Category_Name']; ?> | Status: <?php echo $content['Status']; ?></p>
    <div><?php echo nl2br($content['Body']); ?></div>
    <h3>Media</h3>
    <?php
    $media_sql = "SELECT * FROM Media WHERE Content_ID = $id";
    $media_res = $conn->query($media_sql);
    if ($media_res->num_rows > 0) {
        while($media = $media_res->fetch_assoc()) {
            echo "<p><a href='" . $media['filePath'] . "' target='_blank'>" . $media['filename'] . "</a></p>";
        }
    } else {
        echo "<p>No media attached.</p>";
    }
    ?>
    <a href="index.php">Back to Home</a>
</body>
</html>