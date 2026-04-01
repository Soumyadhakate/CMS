<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>CMS Home</title>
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
    <h1>Content Management System</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="login.php">Login</a> |
        <a href="register.php">Register</a>
    </nav>
    <h2>Latest Published Articles</h2>
    <?php
    $sql = "SELECT Content.*, Users.Username, Category.Category_Name
            FROM Content
            JOIN Users ON Content.User_ID = Users.User_ID
            JOIN Category ON Content.Category_ID = Category.Category_ID
            WHERE Status = 'Published'
            ORDER BY Published_Date DESC";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<h3>" . $row['Title'] . "</h3>";
            echo "<p>By " . $row['Username'] . " | Category: " . $row['Category_Name'] . "</p>";
            echo "<p>" . substr($row['Body'], 0, 200) . "...</p>";
            echo "<a href='content.php?id=" . $row['Content_ID'] . "'>Read more</a><hr>";
        }
    } else {
        echo "No content available.";
    }
    ?>
</body>
</html>