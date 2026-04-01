<?php include 'auth.php'; include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Add Content</title>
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
    <h2>Add New Content</h2>
    <form method="post">
        Title: <input type="text" name="title" required><br>
        Body: <textarea name="body" rows="10" cols="50" required></textarea><br>
        Category:
        <select name="category_id">
            <?php
            $cat = $conn->query("SELECT * FROM Category");
            while($c = $cat->fetch_assoc()) {
                echo "<option value='".$c['Category_ID']."'>".$c['Category_Name']."</option>";
            }
            ?>
        </select><br>
        Status:
        <select name="status">
            <option value="Draft">Draft</option>
            <option value="Published">Published</option>
        </select><br>
        <input type="submit" name="submit" value="Save">
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $body = $_POST['body'];
        $cat_id = $_POST['category_id'];
        $status = $_POST['status'];
        $user_id = $_SESSION['user_id'];
        $published_date = ($status == 'Published') ? date('Y-m-d') : NULL;
        $max_id = $conn->query("SELECT MAX(Content_ID) AS max FROM Content")->fetch_assoc()['max'];
        $new_id = $max_id + 1;
        $insert = "INSERT INTO Content (Content_ID, Title, Status, Body, Published_Date, User_ID, Category_ID)
                   VALUES ($new_id, '$title', '$status', '$body', '$published_date', $user_id, $cat_id)";
        if ($conn->query($insert)) {
            echo "Content added. <a href='dashboard.php'>Back to Dashboard</a>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>