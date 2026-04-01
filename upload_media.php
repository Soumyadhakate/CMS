<?php include 'auth.php'; include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Upload Media</title>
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
    <h2>Upload Media</h2>
    <form method="post" enctype="multipart/form-data">
        Content:
        <select name="content_id">
            <?php
            $user_id = $_SESSION['user_id'];
            $contents = $conn->query("SELECT Content_ID, Title FROM Content WHERE User_ID=$user_id");
            while($c = $contents->fetch_assoc()) {
                echo "<option value='".$c['Content_ID']."'>".$c['Title']."</option>";
            }
            ?>
        </select><br>
        File: <input type="file" name="media_file" required><br>
        <input type="submit" name="submit" value="Upload">
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $content_id = $_POST['content_id'];
        $file = $_FILES['media_file'];
        $filename = $file['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $target = "uploads/" . basename($filename);
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $max_media = $conn->query("SELECT MAX(Media_ID) AS max FROM Media")->fetch_assoc()['max'];
            $new_media_id = $max_media + 1;
            $updatedBy = $_SESSION['user_id'];
            $updatedDate = date('Y-m-d');
            $sql = "INSERT INTO Media (Media_ID, filename, fileType, filePath, updatedDate, updatedBy, Content_ID)
                    VALUES ($new_media_id, '$filename', '$filetype', '$target', '$updatedDate', $updatedBy, $content_id)";
            if ($conn->query($sql)) {
                echo "Upload successful.";
            } else {
                echo "Database error: " . $conn->error;
            }
        } else {
            echo "File upload failed.";
        }
    }
    ?>
</body>
</html>