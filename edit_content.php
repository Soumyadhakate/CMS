<?php include 'auth.php'; include 'config.php'; ?>
<?php
$id = $_GET['id'];
$content = $conn->query("SELECT * FROM Content WHERE Content_ID=$id")->fetch_assoc();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $body = $_POST['body'];
    $cat_id = $_POST['category_id'];
    $status = $_POST['status'];
    $published_date = ($status == 'Published') ? date('Y-m-d') : NULL;
    $update = "UPDATE Content SET Title='$title', Body='$body', Category_ID=$cat_id, Status='$status', Published_Date='$published_date' WHERE Content_ID=$id";
    if ($conn->query($update)) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Content</title><style>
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
    <h2>Edit Content</h2>
    <form method="post">
        Title: <input type="text" name="title" value="<?php echo $content['Title']; ?>" required><br>
        Body: <textarea name="body" rows="10" cols="50"><?php echo $content['Body']; ?></textarea><br>
        Category:
        <select name="category_id">
            <?php
            $cat = $conn->query("SELECT * FROM Category");
            while($c = $cat->fetch_assoc()) {
                $selected = ($c['Category_ID'] == $content['Category_ID']) ? "selected" : "";
                echo "<option value='".$c['Category_ID']."' $selected>".$c['Category_Name']."</option>";
            }
            ?>
        </select><br>
        Status:
        <select name="status">
            <option value="Draft" <?php if($content['Status']=='Draft') echo "selected"; ?>>Draft</option>
            <option value="Published" <?php if($content['Status']=='Published') echo "selected"; ?>>Published</option>
        </select><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>