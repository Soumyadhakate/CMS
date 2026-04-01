<?php include 'auth.php'; include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title>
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
    <h2>Welcome, <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)</h2>
    <a href="add_content.php">Add New Content</a> |
    <a href="logout.php">Logout</a>
    <h3>Your Content</h3>
    <?php
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT Content.*, Category.Category_Name
            FROM Content
            JOIN Category ON Content.Category_ID = Category.Category_ID
            WHERE User_ID = $user_id";
    $result = $conn->query($sql);
    echo "<table border='1'>";
    echo "全天<th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Title'] . "</td>";
        echo "<td>" . $row['Category_Name'] . "</td>";
        echo "<td>" . $row['Status'] . "</td>";
        echo "<td>
                <a href='edit_content.php?id=" . $row['Content_ID'] . "'>Edit</a> |
                <a href='delete_content.php?id=" . $row['Content_ID'] . "' onclick='return confirm(\"Delete?\")'>Delete</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>
</body>
</html>